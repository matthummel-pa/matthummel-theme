/**
 * "Your download has started" dialog (partials/download-dialog.blade.php).
 *
 * A free download link (data-download-dialog, from App\mh_download_dialog_attrs) keeps its normal behavior: the browser
 * saves the zip. This only opens the dialog next to it, with install steps, a retry link and an optional newsletter
 * signup. With JS off, or in a browser without <dialog>, the link just downloads.
 */
import { trackEvent } from './track.js'

export function initDownloadDialog() {
  const dialog = document.querySelector('[data-download-dialog-root]')
  if (!dialog || typeof dialog.showModal !== 'function') return

  document.addEventListener('click', (event) => {
    const link = event.target.closest?.('a[data-download-dialog]')
    // Modified clicks (new tab, save as) are the visitor choosing something else: leave them alone.
    if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return

    fill(dialog, link)
    // The click is not prevented, so the download starts. Open the dialog on the next frame so the browser has the click first.
    window.requestAnimationFrame(() => open(dialog))
  })

  dialog.addEventListener('click', (event) => {
    // A click on the backdrop lands on the <dialog> itself.
    if (event.target === dialog || event.target.closest('[data-dl-close]')) dialog.close()
  })

  initNewsletter(dialog)
}

function open(dialog) {
  if (dialog.open) return
  dialog.showModal()
  dialog.classList.add('is-open')
  // Focus the heading so screen readers announce "… is downloading" first.
  dialog.querySelector('#mh-dl-title')?.focus()
}

function fill(dialog, link) {
  const name = link.dataset.downloadName || ''
  const file = link.dataset.downloadFile || ''
  const kind = link.dataset.downloadKind === 'plugin' ? 'plugin' : 'theme'
  const installer = link.dataset.downloadInstaller || ''

  if (name) dialog.querySelectorAll('[data-dl-name]').forEach((el) => { el.textContent = name })
  if (file) dialog.querySelectorAll('[data-dl-file]').forEach((el) => { el.textContent = file })

  const again = dialog.querySelector('[data-dl-again]')
  if (again) again.href = link.href

  dialog.querySelectorAll('[data-dl-steps]').forEach((list) => { list.hidden = list.dataset.dlSteps !== kind })

  const hasInstaller = installer.startsWith('https://')
  const installerWrap = dialog.querySelector('[data-dl-installer]')
  const noInstaller = dialog.querySelector('[data-dl-no-installer]')
  if (installerWrap) installerWrap.hidden = !hasInstaller
  if (noInstaller) noInstaller.hidden = hasInstaller
  const installerLink = dialog.querySelector('[data-dl-installer-link]')
  if (installerLink && hasInstaller) installerLink.href = installer

  const form = dialog.querySelector('[data-dl-news]')
  if (!form) return
  form.dataset.product = link.dataset.downloadDialog || ''
  const tag = form.querySelector('[data-dl-tag]')
  if (tag) tag.value = /^\d+$/.test(link.dataset.downloadTag || '') ? link.dataset.downloadTag : ''
}

function initNewsletter(dialog) {
  const form = dialog.querySelector('[data-dl-news]')
  if (!form) return

  const opt = form.querySelector('[data-dl-opt]')
  const fields = form.querySelector('[data-dl-fields]')
  const msg = form.querySelector('[data-dl-msg]')
  const button = form.querySelector('button[type="submit"]')

  opt?.addEventListener('change', () => {
    if (!fields) return
    fields.hidden = !opt.checked
    opt.setAttribute('aria-expanded', opt.checked ? 'true' : 'false')
    if (opt.checked) form.querySelector('#mh-dl-email')?.focus()
  })

  form.addEventListener('submit', (event) => {
    event.preventDefault()
    if (!opt?.checked || !form.reportValidity()) return

    setMessage(msg, 'Sending…', '')
    if (button) button.disabled = true

    subscribe(form)
      .then((reply) => {
        if (reply?.result === 'success') {
          setMessage(msg, 'You’re on the list. Watch your inbox for the first note.', 'ok')
          if (fields) fields.hidden = true
          if (opt) opt.disabled = true
          // No email or other personal data in the event (gtm-ga4-analytics.md).
          trackEvent('sign_up', { signup_source: `${form.dataset.product || 'free'}_download` })
          return
        }
        if (reply?.msg === 'captcha') {
          submitNatively(form, msg, button)
          return
        }
        setMessage(msg, cleanMessage(reply?.msg), 'err')
        if (button) button.disabled = false
      })
      .catch(() => submitNatively(form, msg, button))
  })
}

/**
 * Mailchimp did not answer (blocked script, offline) or wants a captcha: send the form the normal way in a new tab
 * so this page and its download stay put. Mailchimp's own page finishes the signup.
 */
function submitNatively(form, msg, button) {
  setMessage(msg, 'Finishing your signup in a new tab…', '')
  form.target = '_blank'
  form.submit()
  if (button) button.disabled = false
}

/**
 * Mailchimp hosted forms answer JSONP only (no CORS), the same way the site's footer form already submits.
 * Resolves with Mailchimp's reply, rejects on a load error or after 12 seconds.
 */
function subscribe(form) {
  return new Promise((resolve, reject) => {
    const callback = `mhDlCb${Date.now()}`
    const params = new URLSearchParams({ u: form.dataset.u, id: form.dataset.id, f_id: form.dataset.fid, c: callback })
    new FormData(form).forEach((value, key) => {
      if (key === 'tags' && value === '') return
      params.append(key, String(value))
    })

    const script = document.createElement('script')
    let timer = 0
    const cleanup = () => {
      window.clearTimeout(timer)
      delete window[callback]
      script.remove()
    }

    window[callback] = (reply) => {
      cleanup()
      resolve(reply)
    }
    script.onerror = () => {
      cleanup()
      reject(new Error('mailchimp_unreachable'))
    }
    timer = window.setTimeout(() => {
      cleanup()
      reject(new Error('mailchimp_timeout'))
    }, 12000)

    script.src = `https://${form.dataset.host}/subscribe/post-json?${params.toString()}`
    document.body.appendChild(script)
  })
}

function cleanMessage(raw) {
  // Mailchimp replies with HTML and a "0 - " field prefix. Show plain text only.
  const text = String(raw || '').replace(/<[^>]*>/g, '').replace(/^\d+ - /, '').trim()
  if (/already subscribed/i.test(text)) return 'That address is already on the list. Thanks!'
  return text || 'Something went wrong. Please try again.'
}

function setMessage(el, text, state) {
  if (!el) return
  el.textContent = text
  if (state) el.dataset.state = state
  else delete el.dataset.state
}
