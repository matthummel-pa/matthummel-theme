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
import { useSelect } from '@wordpress/data'
import { __ } from '@wordpress/i18n'

import metadata from './block.json'

const TEMPLATE = [['core/list', {}, [['core/list-item', { placeholder: 'First key point' }]]]]

/** The post's headings, in order, including ones nested in groups and columns. */
function findHeadings(blocks, levels) {
  return blocks.flatMap((block) => {
    // Headings typed inside an automatic box aren't printed.
    if (block.name === metadata.name && block.attributes.autoHeadings) return []
    if (block.name !== 'core/heading') return findHeadings(block.innerBlocks, levels)

    // Heading content is HTML (a string, or RichTextData that converts to one).
    const html = String(block.attributes.content ?? '')
    const text = new window.DOMParser().parseFromString(html, 'text/html').body.textContent.trim()
    const level = block.attributes.level ?? 2

    // A written "At a glance" heading shouldn't list itself.
    return text && text.toLowerCase() !== 'at a glance' && levels.includes(level) ? [{ key: block.clientId, text, level }] : []
  })
}

function Edit({ attributes, setAttributes }) {
  const { title, showIcon, dividers, headerColor, titleColor, accentColor, autoHeadings, includeSubheadings } = attributes
  const blocks = useSelect((select) => select('core/block-editor').getBlocks(), [])
  const headings = autoHeadings ? findHeadings(blocks, includeSubheadings ? [2, 3] : [2]) : []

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
            label={__('Fill from the post headings', 'sage')}
            help={__('Lists each H2 as a link that jumps to that section. Until the post has one, your typed points show.', 'sage')}
            checked={autoHeadings}
            onChange={(value) => setAttributes({ autoHeadings: value })}
          />
          {autoHeadings && (
            <ToggleControl
              __nextHasNoMarginBottom
              label={__('Include H3 subheadings', 'sage')}
              checked={includeSubheadings}
              onChange={(value) => setAttributes({ includeSubheadings: value })}
            />
          )}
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
        {/* With no headings to list, visitors get the typed points, so show those. */}
        {headings.length ? (
          <div className="mh-summary__body">
            <ul className="mh-summary__toc">
              {headings.map((heading) => (
                <li key={heading.key} className={`is-level-${heading.level}`}>
                  <a href="#" onClick={(event) => event.preventDefault()}>
                    {heading.text}
                  </a>
                </li>
              ))}
            </ul>
          </div>
        ) : (
          <div {...bodyProps} />
        )}
      </div>
    </>
  )
}

registerBlockType(metadata.name, {
  ...metadata,
  edit: Edit,
  save: () => <InnerBlocks.Content />,
})
