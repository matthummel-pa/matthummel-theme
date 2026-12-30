// Example spec: the WordPress update checklist post. Copy this file outside the repo and edit it.
// Run: node example.mjs /tmp/post-graphics-out
import { checklist, columns, featured, flow, light, list, note, render } from './lib.mjs'

const graphics = {
  'wordpress-update-checklist-featured': featured({
    chip: 'Toolbox',
    eyebrow: 'Checklist · about 30 minutes',
    title: 'WordPress <mark>update checklist</mark>',
    sub: 'What to do before and after you click Update.',
    right: list('Every update', [
      ['Back up files and database', 'And know how to restore it.'],
      ['Update one thing at a time', 'So you know what caused a problem.'],
    ]),
  }),
  'wordpress-update-checklist-before-after': light({
    eyebrow: 'Print it and tape it up',
    title: 'The WordPress <em>update checklist</em>',
    body:
      columns([
        checklist(['Before you click', 'blue'], ['Back up files and database', 'Pick a quiet time']),
        checklist(['Right after', 'green'], ['Home page loads and looks right', 'Contact form sends']),
      ]) + note('Then clear your cache and open the site on your phone.'),
    source: 'matthummel.com/wordpress-update-checklist',
  }),
  'wordpress-update-order': light({
    eyebrow: 'One piece at a time',
    title: 'The order to <em>update in</em>',
    body: flow([
      ['Plugins', 'One at a time.'],
      ['Theme', 'Once the plugins are done.'],
      ['WordPress', 'The core update goes last.'],
    ]),
    source: 'The exception comes from the WordPress.org update guide',
  }),
}

await render(graphics, process.argv[2] ?? './out')
