/**
 * Reader widget behaviour (markup: app/reader.php). Plays saved AI narration, or reads with the
 * browser's own voice when a post has none. Text size and speed are remembered in this browser only.
 */
import { copyText } from './writing-tools.js'
import { trackEvent } from './track.js'

const SIZES = [1, 1.15, 1.3, 0.9]
const RTL = ['ar', 'he']

function remember(key, value) {
  try {
    window.localStorage.setItem(key, value)
  } catch {
    // private mode
  }
}

function recall(key) {
  try {
    return window.localStorage.getItem(key)
  } catch {
    return null
  }
}

export function initReader() {
  const root = document.querySelector('[data-mh-reader]')
  const original = document.querySelector('#post-prose') || root?.closest('.entry-content')
  if (!root || !original) return

  // A block placed inside the post sits above the text instead, so translating can't remove it.
  if (original.contains(root)) original.before(root)

  const find = (name) => root.querySelector(`[data-reader="${name}"]`)
  const status = root.querySelector('[data-reader-status]')
  const note = root.querySelector('[data-reader-note]')
  const player = root.querySelector('[data-reader-player]')
  const listen = find('listen')
  const speed = find('speed')
  const title = document.querySelector('h1')
  const titleText = title?.textContent ?? ''
  const noteText = note?.textContent ?? ''
  const text = JSON.parse(root.getAttribute('data-strings') || '{}')
  const postId = root.getAttribute('data-post')
  const audioUrls = JSON.parse(root.getAttribute('data-audio') || '[]')
  const canSpeak = 'speechSynthesis' in window
  const translations = new Map()
  let prose = original
  let lang = ''
  let audio = null
  let index = 0
  let isPlaying = false
  let queue = []
  let turn = 0
  let attempt = 0
  let size = 0

  root.hidden = false
  // Only now that this Share menu works does the header's row go.
  const heroShare = document.querySelector('.post-hero-share')
  if (heroShare && find('copy')) heroShare.hidden = true

  function track(action, params = {}) {
    trackEvent('reader_action', { reader_action: action, post_id: postId, ...params })
  }

  /* ── Listening ─────────────────────────────────────────── */

  // Recorded narration is in the original language only.
  const useAudio = () => audioUrls.length > 0 && lang === ''

  function setPlaying(playing) {
    isPlaying = playing
    if (!listen) return
    listen.querySelector('[data-reader-label]').textContent = listen.getAttribute(playing ? 'data-label-pause' : 'data-label-play')
    listen.querySelector('[data-reader-icon="play"]').hidden = playing
    listen.querySelector('[data-reader-icon="pause"]').hidden = !playing
  }

  function mark(node) {
    document.querySelector('.mh-reading-now')?.classList.remove('mh-reading-now')
    if (!node) return
    node.classList.add('mh-reading-now')
    const box = node.getBoundingClientRect()
    if (box.top < 80 || box.bottom > window.innerHeight) {
      node.scrollIntoView({ block: 'center', behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' })
    }
  }

  function stop() {
    turn += 1
    attempt += 1
    audio?.pause()
    audio = null
    if (canSpeak) window.speechSynthesis.cancel()
    mark(null)
    index = 0
    queue = []
    setPlaying(false)
  }

  /** A list item's own words; a nested list is read item by item. */
  function textOf(node) {
    const copy = node.cloneNode(true)
    copy.querySelectorAll('ul, ol').forEach((list) => list.remove())
    return copy.textContent.trim()
  }

  function readable() {
    const nodes = [...prose.querySelectorAll('p, h2, h3, h4, h5, h6, li, blockquote')].filter(
      (node) => !node.closest('pre, figure, table, .mh-reader') && !node.querySelector(':scope > p') && textOf(node)
    )
    return title ? [title, ...nodes] : nodes
  }

  function speak() {
    const node = queue[index]
    if (!node) return stop()
    const current = ++turn
    window.speechSynthesis.cancel()
    const utterance = new SpeechSynthesisUtterance(textOf(node))
    utterance.lang = lang || document.documentElement.lang || 'en-US'
    utterance.rate = Number(speed?.value || 1)
    const chosen = browserVoices().find((voice) => voice.name === voiceSelect?.value)
    if (chosen) utterance.voice = chosen
    utterance.onend = () => {
      if (current !== turn) return
      index += 1
      speak()
    }
    utterance.onerror = (event) => {
      if (current !== turn || event.error === 'interrupted' || event.error === 'canceled') return
      status.textContent = text.speechFailed
      stop()
    }
    mark(node)
    window.speechSynthesis.speak(utterance)
  }

  function playAudio() {
    if (!audio) {
      const player = new Audio(audioUrls[index])
      audio = player
      player.addEventListener('ended', () => {
        if (player !== audio) return
        index += 1
        audio = null
        if (index >= audioUrls.length) return stop()
        // A skip while paused can end a part; stay paused.
        if (isPlaying) playAudio()
      })
    }
    audio.playbackRate = Number(speed?.value || 1)
    const mine = ++attempt
    audio.play().catch(() => {
      // Pausing before playback starts also rejects; only report the current try.
      if (mine !== attempt) return
      status.textContent = text.audioFailed
      setPlaying(false)
    })
  }

  function toggleListen() {
    status.textContent = ''
    if (isPlaying) {
      // Browser voices pause unreliably, so stop and restart at the same paragraph.
      turn += 1
      attempt += 1
      if (useAudio()) audio?.pause()
      else window.speechSynthesis.cancel()
      setPlaying(false)
      return
    }
    if (!useAudio() && !canSpeak) {
      status.textContent = text.noSpeech
      return
    }
    player.hidden = false
    setPlaying(true)
    track('listen', { reader_voice: useAudio() ? 'recorded' : 'browser', language: lang || 'original' })
    if (useAudio()) return playAudio()
    if (!queue.length) queue = readable()
    speak()
  }

  function skip(step) {
    if (useAudio()) {
      if (!audio) return
      if (step < 0 && audio.currentTime < 3 && index > 0) {
        index -= 1
        audio.pause()
        audio = null
        if (isPlaying) playAudio()
        return
      }
      audio.currentTime = Math.max(0, audio.currentTime + step * 15)
      return
    }
    if (!queue.length) return
    index = Math.min(queue.length - 1, Math.max(0, index + step))
    if (isPlaying) speak()
  }

  if (listen && !canSpeak && !audioUrls.length) listen.hidden = true
  speed?.addEventListener('change', () => {
    remember('mh-reader-speed', speed.value)
    if (audio) audio.playbackRate = Number(speed.value)
    else if (isPlaying) speak()
  })
  if (speed && recall('mh-reader-speed')) speed.value = recall('mh-reader-speed')

  /* ── Browser voices ────────────────────────────────────── */

  const voiceSelect = find('voice')

  /** Voices for the showing language, most human-sounding first: browsers name their neural ones. */
  function browserVoices() {
    if (!canSpeak) return []
    const wanted = (lang || document.documentElement.lang || 'en').slice(0, 2).toLowerCase()
    const score = (voice) =>
      (/natural|neural/i.test(voice.name) ? 4 : 0) + (/premium|enhanced|siri|online|google/i.test(voice.name) ? 2 : 0) + (voice.default ? 1 : 0)
    return window.speechSynthesis
      .getVoices()
      .filter((voice) => voice.lang.slice(0, 2).toLowerCase() === wanted)
      .sort((a, b) => score(b) - score(a))
  }

  /** The list arrives late in some browsers, and only matters when the browser is doing the reading. */
  function fillVoices() {
    if (!voiceSelect) return
    const voices = useAudio() ? [] : browserVoices()
    const saved = recall(`mh-reader-voice-${lang}`)
    voiceSelect.replaceChildren(...voices.map((voice) => new Option(voice.name.replace(/^Microsoft /, ''), voice.name)))
    if (voices.some((voice) => voice.name === saved)) voiceSelect.value = saved
    voiceSelect.closest('[data-reader-voices]').hidden = voices.length < 2
  }

  fillVoices()
  if (canSpeak) window.speechSynthesis.addEventListener('voiceschanged', fillVoices)
  voiceSelect?.addEventListener('change', () => {
    remember(`mh-reader-voice-${lang}`, voiceSelect.value)
    if (isPlaying) speak()
  })

  /* ── Focus mode ────────────────────────────────────────── */

  const focusButton = find('focus')

  /** Hide every sibling along the way from the title, widget, and text up to <body>. */
  function setFocusMode(on) {
    document.querySelectorAll('.mh-focus-hidden').forEach((node) => node.classList.remove('mh-focus-hidden'))
    document.body.classList.toggle('mh-focus', on)
    focusButton.setAttribute('aria-pressed', on ? 'true' : 'false')
    focusButton.querySelector('[data-reader-label]').textContent = on ? text.exitFocus : text.focus
    if (!on) return

    const keep = [title, root, original, prose].filter(Boolean)
    const path = new Set(keep)
    keep.forEach((node) => {
      for (let parent = node.parentElement; parent && parent !== document.documentElement; parent = parent.parentElement) path.add(parent)
    })
    path.forEach((node) => {
      if (keep.includes(node)) return
      for (const child of node.children) {
        if (!path.has(child) && !['SCRIPT', 'STYLE'].includes(child.tagName)) child.classList.add('mh-focus-hidden')
      }
    })
    root.scrollIntoView({ block: 'center' })
  }

  /* ── Text size ─────────────────────────────────────────── */

  function setSize(next) {
    size = next % SIZES.length
    original.style.zoom = prose.style.zoom = SIZES[size]
    remember('mh-reader-size', String(size))
    // The text height changed, so the reading progress bar needs another look.
    window.dispatchEvent(new Event('scroll'))
  }

  if (find('size') && recall('mh-reader-size')) setSize(Number(recall('mh-reader-size')) || 0)

  /* ── Translation ───────────────────────────────────────── */

  /** Ids move to whichever copy is showing, so "On this page" links keep working. */
  function moveIds(from, to) {
    from.querySelectorAll('[id]').forEach((node) => {
      node.dataset.readerId = node.id
      node.removeAttribute('id')
    })
    to.querySelectorAll('[data-reader-id]').forEach((node) => {
      node.id = node.dataset.readerId
    })
  }

  function showCopy(next, code, heading) {
    stop()
    if (next !== prose) {
      moveIds(prose, next)
      prose.hidden = true
      next.hidden = false
      // Focus mode may have hidden this copy while it wasn't showing.
      next.classList.remove('mh-focus-hidden')
      next.style.zoom = prose.style.zoom
      prose = next
    }
    lang = code
    fillVoices()
    if (title) {
      title.textContent = heading
      if (code) title.lang = code
      else title.removeAttribute('lang')
    }
    // The reading progress bar measures whichever copy is showing.
    window.dispatchEvent(new Event('scroll'))
    if (note) note.textContent = code ? text.machine : noteText
    root.querySelectorAll('[data-reader="lang"]').forEach((button) => {
      button.setAttribute('aria-pressed', button.getAttribute('data-lang') === code ? 'true' : 'false')
    })
  }

  let request = 0

  async function translate(code) {
    // A later choice wins over one still loading.
    const mine = ++request
    status.textContent = ''
    if (code === lang) return
    if (!code) return showCopy(original, '', titleText)
    try {
      if (!translations.has(code)) {
        status.textContent = text.loading
        const response = await fetch(root.getAttribute('data-rest') + code)
        if (!response.ok) throw new Error(`HTTP ${response.status}`)
        const data = await response.json()
        if (mine !== request) return
        const copy = original.cloneNode(false)
        copy.removeAttribute('id')
        copy.removeAttribute('itemprop')
        copy.lang = code
        copy.dir = RTL.includes(code) ? 'rtl' : 'ltr'
        // Saved on the server through wp_kses_post().
        copy.innerHTML = data.html
        copy.querySelectorAll('[id]').forEach((node) => {
          node.dataset.readerId = node.id
          node.removeAttribute('id')
        })
        // Translated headings take the ids of the matching originals.
        const ids = [...original.querySelectorAll('h2, h3')].map((node) => node.id || node.dataset.readerId)
        const headings = copy.querySelectorAll('h2, h3')
        // Only when they line up one to one; a wrong jump is worse than none.
        if (headings.length === ids.length) {
          headings.forEach((node, i) => {
            if (ids[i]) node.dataset.readerId = ids[i]
          })
        }
        copy.hidden = true
        original.after(copy)
        translations.set(code, { copy, title: data.title })
      }
      if (mine !== request) return
      const saved = translations.get(code)
      showCopy(saved.copy, code, saved.title)
      status.textContent = ''
      track('translate', { language: code })
    } catch {
      if (mine !== request) return
      status.textContent = text.loadFailed
    }
  }

  /* ── Menus, share, and clicks ──────────────────────────── */

  const menus = [...root.querySelectorAll('.mh-reader__menu')]
  const closeMenus = (except) => menus.forEach((menu) => menu !== except && menu.removeAttribute('open'))
  menus.forEach((menu) => menu.addEventListener('toggle', () => menu.open && closeMenus(menu)))
  document.addEventListener('click', (event) => !root.contains(event.target) && closeMenus())
  document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return
    const open = menus.find((menu) => menu.open)
    if (open) {
      closeMenus()
      open.querySelector('summary').focus()
      return
    }
    if (document.body.classList.contains('mh-focus')) {
      setFocusMode(false)
      focusButton.focus()
    }
  })

  // Comments are hidden in focus mode, so following the link leaves it first.
  root.querySelector('a[href="#comments"]')?.addEventListener('click', () => {
    if (document.body.classList.contains('mh-focus')) setFocusMode(false)
  })

  const nativeShare = find('native-share')
  if (nativeShare && navigator.share) nativeShare.parentElement.hidden = false

  /** Closing a menu hides the control that was used, so focus goes back to its button. */
  function closeFrom(control) {
    const menu = control.closest('.mh-reader__menu')
    const hadFocus = menu?.contains(document.activeElement)
    closeMenus()
    if (hadFocus) menu.querySelector('summary').focus()
  }

  root.addEventListener('click', async (event) => {
    const control = event.target.closest('[data-reader]')
    if (!control) return
    const action = control.getAttribute('data-reader')
    const url = window.location.href.split('#')[0]

    if (action === 'listen') toggleListen()
    if (action === 'back') skip(-1)
    if (action === 'forward') skip(1)
    if (action === 'size') setSize(size + 1)
    if (action === 'focus') {
      const on = !document.body.classList.contains('mh-focus')
      setFocusMode(on)
      if (on) track('focus')
    }
    if (action === 'lang') {
      closeFrom(control)
      translate(control.getAttribute('data-lang'))
    }
    if (action === 'network') trackEvent('social_or_repo_click', { platform: control.getAttribute('data-platform') })
    if (action === 'native-share') {
      try {
        await navigator.share({ title: titleText.trim(), url })
        track('share')
      } catch {
        // the visitor closed the share sheet
      }
    }
    if (action === 'copy') {
      const ok = await copyText(url)
      status.textContent = ok ? control.getAttribute('data-label-done') : text.copyFailed
      closeFrom(control)
      if (ok) track('copy_link')
    }
  })

  window.addEventListener('pagehide', stop)
}
