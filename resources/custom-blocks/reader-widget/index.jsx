/**
 * Reader widget: the editor side. The preview is the real server markup, so the icons
 * and choices match the site. Behaviour on the site is resources/js/reader.js.
 */
import { registerBlockType } from '@wordpress/blocks'
import { useBlockProps, InspectorControls } from '@wordpress/block-editor'
import { PanelBody, ToggleControl, Disabled } from '@wordpress/components'
import { useSelect } from '@wordpress/data'
import ServerSideRender from '@wordpress/server-side-render'
import { __ } from '@wordpress/i18n'

import metadata from './block.json'

const TOOLS = [
  ['showListen', __('Listen', 'sage')],
  ['showTranslate', __('Translate', 'sage')],
  ['showFocus', __('Focus mode', 'sage')],
  ['showTextSize', __('Text size', 'sage')],
  ['showShare', __('Share', 'sage')],
  ['showComments', __('Comments link', 'sage')],
]

function Edit({ attributes, setAttributes }) {
  const postId = useSelect((select) => select('core/editor')?.getCurrentPostId(), [])

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Tools to show', 'sage')}>
          {TOOLS.map(([key, label]) => (
            <ToggleControl
              key={key}
              __nextHasNoMarginBottom
              label={label}
              checked={attributes[key]}
              onChange={(value) => setAttributes({ [key]: value })}
            />
          ))}
        </PanelBody>
      </InspectorControls>
      <div {...useBlockProps()}>
        <Disabled>
          <ServerSideRender block={metadata.name} attributes={attributes} urlQueryArgs={{ post_id: postId }} />
        </Disabled>
      </div>
    </>
  )
}

registerBlockType(metadata.name, { edit: Edit, save: () => null })
