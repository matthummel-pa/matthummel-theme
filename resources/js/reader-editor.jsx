/**
 * Post sidebar panel: make the narration and translations for a post (app/reader.php).
 */
import { registerPlugin } from '@wordpress/plugins'
import { PluginDocumentSettingPanel } from '@wordpress/editor'
import { Button, ToggleControl, SelectControl, Notice } from '@wordpress/components'
import { useSelect } from '@wordpress/data'
import { useEntityProp } from '@wordpress/core-data'
import { useEffect, useState } from '@wordpress/element'
import apiFetch from '@wordpress/api-fetch'
import { __, sprintf } from '@wordpress/i18n'

function ReaderPanel() {
  const { postId, postType, isDirty, isSaving } = useSelect((select) => {
    const editor = select('core/editor')
    return {
      postId: editor.getCurrentPostId(),
      postType: editor.getCurrentPostType(),
      isDirty: editor.isEditedPostDirty(),
      isSaving: editor.isSavingPost(),
    }
  }, [])
  const [meta, setMeta] = useEntityProp('postType', postType, 'meta')
  const [info, setInfo] = useState(null)
  const [busy, setBusy] = useState('')
  const [isLoading, setLoading] = useState(true)
  const [sample, setSample] = useState('')
  const [error, setError] = useState('')
  const base = `/mh/v1/reader/${postId}`
  const isPost = postType === 'post'

  function refresh() {
    setLoading(true)
    return apiFetch({ path: base })
      .then(setInfo)
      .catch((e) => setError(e.message))
      .finally(() => setLoading(false))
  }

  useEffect(() => {
    if (isPost && !isSaving) refresh()
  }, [postId, isPost, isSaving])

  if (!isPost) return null

  /** One request per part, so a long post never hits a server time limit. */
  async function generate(label, path, parts) {
    setError('')
    let total = parts
    try {
      for (let part = 0; part < total; part += 1) {
        /* translators: 1: what is being made, 2: part number, 3: number of parts. */
        setBusy(sprintf(__('%1$s: part %2$d of %3$d…', 'sage'), label, part + 1, total))
        // The server's count wins: the post may have grown since the panel loaded.
        total = (await apiFetch({ path, method: 'POST', data: { part } })).total
      }
    } catch (e) {
      setError(e.message)
    }
    setBusy('')
    await refresh()
  }

  async function playSample() {
    setError('')
    setSample('')
    setBusy(__('Making a sample…', 'sage'))
    try {
      const data = { voice: meta?._mh_reader_voice || info.defaultVoice, style: meta?._mh_reader_style || undefined }
      setSample((await apiFetch({ path: `${base}/sample`, method: 'POST', data })).src)
    } catch (e) {
      setError(e.message)
    }
    setBusy('')
  }

  const choices = (list, first) => [{ value: '', label: first }, ...Object.entries(list).map(([value, label]) => ({ value, label }))]

  async function remove() {
    setError('')
    setBusy(__('Deleting audio…', 'sage'))
    await apiFetch({ path: `${base}/audio`, method: 'DELETE' }).catch((e) => setError(e.message))
    await refresh()
    setBusy('')
  }

  const isLocked = busy !== '' || isDirty || isSaving || isLoading

  return (
    <PluginDocumentSettingPanel name="mh-reader" title={__('Reader audio and translations', 'sage')}>
      {error && (
        <Notice status="error" isDismissible={false}>
          {error}
        </Notice>
      )}
      {isDirty && <p>{__('Save the post first.', 'sage')}</p>}
      <p role="status">{busy}</p>
      {info && (
        <>
          <p>
            {info.audio.length
              ? __('Narration is ready.', 'sage')
              : __('No current narration. Visitors hear their browser’s voice.', 'sage')}
          </p>
          {info.audio[0] && <audio controls preload="none" src={info.audio[0]} style={{ width: '100%' }} />}
          <SelectControl
            __next40pxDefaultSize
            __nextHasNoMarginBottom
            label={__('Voice for this post', 'sage')}
            value={meta?._mh_reader_voice || ''}
            options={choices(info.voices, __('Theme setting', 'sage'))}
            onChange={(value) => setMeta({ ...meta, _mh_reader_voice: value })}
          />
          <SelectControl
            __next40pxDefaultSize
            __nextHasNoMarginBottom
            label={__('Speaking style', 'sage')}
            value={meta?._mh_reader_style || ''}
            options={choices(info.styles, __('Theme setting', 'sage'))}
            onChange={(value) => setMeta({ ...meta, _mh_reader_style: value })}
          />
          <Button variant="tertiary" icon="controls-play" disabled={busy !== ''} onClick={playSample}>
            {__('Play sample', 'sage')}
          </Button>
          {sample && <audio controls autoPlay src={sample} style={{ width: '100%' }} />}
          <Button variant="secondary" icon="controls-volumeon" disabled={isLocked} onClick={() => generate(__('Narration', 'sage'), `${base}/audio`, info.audioParts)}>
            {info.audio.length ? __('Regenerate audio', 'sage') : __('Generate audio', 'sage')}
          </Button>
          {info.hasOwnAudio && (
            <Button variant="link" isDestructive disabled={busy !== ''} onClick={remove}>
              {__('Delete audio', 'sage')}
            </Button>
          )}
          {info.languages.map((language) => (
            <p key={language.code}>
              <Button
                variant="secondary"
                icon="translation"
                disabled={isLocked}
                onClick={() => generate(language.name, `${base}/translation/${language.code}`, info.translationParts)}
              >
                {sprintf(language.ready ? __('Redo %s', 'sage') : __('Translate to %s', 'sage'), language.name)}
              </Button>{' '}
              {!language.ready && language.saved && <em>{__('Out of date', 'sage')}</em>}
            </p>
          ))}
          <p>{__('Each run uses your AI provider account.', 'sage')}</p>
        </>
      )}
      <ToggleControl
        __nextHasNoMarginBottom
        label={__('Hide the automatic reader widget on this post', 'sage')}
        checked={!!meta?._mh_reader_off}
        onChange={(value) => setMeta({ ...meta, _mh_reader_off: value })}
      />
    </PluginDocumentSettingPanel>
  )
}

registerPlugin('mh-reader', { render: ReaderPanel })
