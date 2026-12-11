/**
 * Theme block registrations (Gutenberg).
 */
import './tool-grid/index.jsx'
import './tool-card/index.jsx'
import './ship-pipe/index.jsx'
import './ship-step/index.jsx'
import './page/index.jsx'

// Custom blocks: every folder in resources/custom-blocks is picked up here (see its README).
import.meta.glob('../../custom-blocks/*/index.jsx', { eager: true })
