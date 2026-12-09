/**
 * Editor canvas = public page (3.7.9).
 *
 * The canvas is light only (3.66.0), like the public site.
 *
 * Theme classes: on block pages PHP adds `.display-title`, `.lead`, `.btn`
 *    and `.mh-buttons` to core blocks (app/blocks.php). The same classes go on
 *    the matching blocks in the editor, so one set of CSS styles both.
 */
import { addFilter } from '@wordpress/hooks'
import { createHigherOrderComponent } from '@wordpress/compose'
import { useSelect } from '@wordpress/data'

const PAGE_BLOCKS = ['matthummel/hero', 'matthummel/section', 'matthummel/cta-band', 'matthummel/card']

/** Kept so editor.js needs no change. The canvas is light only since 3.66.0, so there is nothing to sync. */
export function initEditorTheme() {}

/* ── Theme classes on core blocks inside page blocks ───────────────────── */

/**
 * Class the front end adds to this block, or '' when it adds none.
 * Mirrors the render_block filter in app/blocks.php.
 */
function themeClassFor(name, attributes, insidePageBlock) {
  if (!insidePageBlock) return ''
  const className = attributes.className || ''
  switch (name) {
    case 'core/heading':
      if (attributes.level === 1) return 'display-title is-hero'
      if (attributes.level === 2) return 'display-title is-section'
      return ''
    case 'core/paragraph':
      return className.includes('is-style-lead') ? 'lead' : ''
    case 'core/buttons':
      return 'mh-buttons'
    default:
      return ''
  }
}

const withThemeClasses = createHigherOrderComponent((BlockListBlock) => {
  return (props) => {
    const insidePageBlock = useSelect(
      (select) => {
        const { getBlockParents, getBlockName } = select('core/block-editor')
        return getBlockParents(props.clientId).some((id) => PAGE_BLOCKS.includes(getBlockName(id)))
      },
      [props.clientId]
    )
    const extra = themeClassFor(props.name, props.attributes, insidePageBlock)
    if (!extra) return <BlockListBlock {...props} />
    return <BlockListBlock {...props} className={[props.className, extra].filter(Boolean).join(' ')} />
  }
}, 'withThemeClasses')

addFilter('editor.BlockListBlock', 'matthummel/theme-classes', withThemeClasses)
