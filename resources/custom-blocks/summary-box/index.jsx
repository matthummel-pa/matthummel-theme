/**
 * Summary box: the editor side. The front end is render.php, the look is style.css.
 * Only the inner blocks are saved, so the markup can change without breaking old posts.
 */
import { registerBlockType } from '@wordpress/blocks'
import {
  useBlockProps,
  useInnerBlocksProps,
  InnerBlocks,
  InspectorControls,
  PanelColorSettings,
  RichText,
} from '@wordpress/block-editor'
import { PanelBody, ToggleControl } from '@wordpress/components'
import { __ } from '@wordpress/i18n'

import metadata from './block.json'

const TEMPLATE = [['core/list', {}, [['core/list-item', { placeholder: 'First key point' }]]]]

function Edit({ attributes, setAttributes }) {
  const { title, showIcon, dividers, headerColor, titleColor, accentColor } = attributes

  // Unset colours are left out so the style.css defaults apply.
  const style = {
    ...(headerColor && { '--mh-sum-head': headerColor }),
    ...(titleColor && { '--mh-sum-title': titleColor }),
    ...(accentColor && { '--mh-sum-accent': accentColor }),
  }
  const blockProps = useBlockProps({ className: dividers ? 'has-dividers' : '', style })
  const bodyProps = useInnerBlocksProps({ className: 'mh-summary__body' }, { template: TEMPLATE })

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Box options', 'sage')}>
          <ToggleControl
            __nextHasNoMarginBottom
            label={__('Show the lightning icon', 'sage')}
            checked={showIcon}
            onChange={(value) => setAttributes({ showIcon: value })}
          />
          <ToggleControl
            __nextHasNoMarginBottom
            label={__('Lines between points', 'sage')}
            checked={dividers}
            onChange={(value) => setAttributes({ dividers: value })}
          />
        </PanelBody>
        <PanelColorSettings
          title={__('Header and accent colours', 'sage')}
          colorSettings={[
            {
              label: __('Header background', 'sage'),
              value: headerColor,
              onChange: (value) => setAttributes({ headerColor: value || '' }),
            },
            {
              label: __('Header text', 'sage'),
              value: titleColor,
              onChange: (value) => setAttributes({ titleColor: value || '' }),
            },
            {
              label: __('Check marks and icon', 'sage'),
              value: accentColor,
              onChange: (value) => setAttributes({ accentColor: value || '' }),
            },
          ]}
        />
      </InspectorControls>

      <div {...blockProps}>
        <div className="mh-summary__head">
          {showIcon && <span className="mh-summary__icon" aria-hidden="true" />}
          <RichText
            tagName="p"
            className="mh-summary__title"
            value={title}
            onChange={(value) => setAttributes({ title: value })}
            placeholder={__('Box title', 'sage')}
            allowedFormats={[]}
          />
        </div>
        <div {...bodyProps} />
      </div>
    </>
  )
}

registerBlockType(metadata.name, {
  ...metadata,
  edit: Edit,
  save: () => <InnerBlocks.Content />,
})
