# UI review

Adapted from the supplied *Unslop UI rules*. Apply all applicable checks to each changed screen. Preserve documented design contracts and explain exceptions. Review the interface, including its empty, loading, error and keyboard states.

## Content

1. Remove text that restates a label or explains an obvious control.
2. Review screenshots twice at 390px and 1280px. Each time, compare a neighbouring screen, cut dispensable elements and close gaps. Record cuts and exceptions.
3. Remove eyebrow labels. Move necessary context into a heading or supporting text.
4. Put normal status in secondary text. Reserve badges for exceptions needing attention.
5. Show live indicators only for a current, data-backed state.
6. Open with the task or result. Skip greetings.
7. Avoid toasts for changes already visible.
8. Name the action instead of using a sparkle icon.
9. Omit button arrows. Use chevrons for disclosure and outward arrows for external links.
10. Number sequential steps only.
11. Separate facts with spacing and columns, without ornamental dots or pipes.
12. Group with headings and space first. Remove redundant borders and nested boxes.
13. Use concrete nouns for screens and plain language.
14. Give actions a verb and object. Avoid vague confirmations.
15. Use plain punctuation. Drop decorative symbols, ellipses and quotes around controls.
16. Verify metrics, customers and claims. Label examples and synthetic data.
17. Cut promotional filler and vague AI superlatives.
18. Use the reader’s vocabulary. Translate internal states.
19. Name the problem, mark the affected field and offer the action that fixes it.
20. Use consistent helpers for dates, times, currency and numbers.

## Appearance

21. Remove colored side stripes. State meaning in words.
22. Prefer flat fills. Avoid glow and decorative gradients.
23. Use one consistent icon family, weight and color. Avoid emoji icons.
24. Limit each component to three text sizes. Use weight and color for hierarchy.
25. Inventory existing components before building. Reuse the component for the same job.
26. Keep scrollbars thin and reserve their space.
27. Use color deliberately for meaning. Check that meaning survives without color.
28. Derive the palette from the subject. Avoid a generic editorial preset.
29. Choose typography and icons together for the product.
30. Leave grid and dot patterns out of content backgrounds.
31. Use real photographs where required. Label missing assets instead of drawing substitutes.
32. Give the screen one strong focal point and cut competing copy.
33. Give one action primary emphasis. Keep alternatives secondary.
34. Use familiar logos where recognition helps, with accessible names.
35. Align nested corners concentrically. Subtract the inset from the outer radius.

## Layout and interaction

36. Inspect three comparable products, record the common pattern and identify inaccessible references.
37. Align titles, row heights, control shapes, case and formats across related screens.
38. Keep content width stable within each section and across tab changes.
39. Align label, field and button edges.
40. Right-align numeric columns and use tabular figures.
41. Space tightly within groups and more generously between groups.
42. Place controls beside their targets.
43. Change the control or layout before squeezing its text.
44. Handle subtasks inline. Avoid nested dialogs.
45. Reserve dimensions for media and asynchronous results.
46. Extend one primary link over each actionable row, keeping secondary controls independent.
47. Use one skeleton matching the result. Show an empty state only after loading.
48. Provide visible hover and keyboard focus on actionable rows.
49. Display content immediately when scrolled into view.
50. Persist search, filters, sort and page tabs in the URL. Check reload, shared links, invalid values, reset and browser navigation. Preserve unrelated parameters and fragments.

## Local decisions

Keep the six page architectures, Fraunces, olive accents and technical drawings. Running heads identify the publication and date. Folios are stable references, including when filtered. Hairlines and sheet frames define the publication structure. Category and tag links use static routes. Archive year uses `?year=2015`.

Reload a year, navigate Back and Forward, then choose all. Check count and permanent folios. Invalid years and script-free visits must show the complete archive.
