# Custom blocks

One folder per block. Anything with a `block.json` in here is picked up automatically: no PHP or import list to edit.

```
resources/custom-blocks/
  summary-box/
    block.json    name, settings you can change, which editor controls show
    index.jsx     what you see and edit in the block editor
    render.php    what visitors see
    style.css     the look, in the editor and on the site
```

## Change the look

- **Summary box links:** turn on **Fill from the post headings** to list every H2 as a jump link instead of typing the points.
- **One block, in the editor:** select it and use the sidebar (colours, border, radius, padding, text size, shadow).
- **Every block of that type:** edit its `style.css`. The variables at the top set the default colours. `style.css` needs no build.

## Add a block

1. Copy `summary-box/` and rename the folder.
2. In `block.json`, change `name` (`matthummel/your-block`) and `title`.
3. Update the class names in `index.jsx`, `render.php` and `style.css`.
4. Run `npm run build` (needed for `index.jsx`).

Bump `version` in `block.json` when you change `style.css`, so browsers fetch the new file.
