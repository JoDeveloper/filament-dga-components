<style>
.library {font-family:var(--ddga-font-ar);line-height:1.6;color:var(--ddga-text-primary);overflow-wrap:anywhere;min-width:0}
.library :is(.library-head,.tools,.library-head nav,.snippet h3){display:flex;flex-wrap:wrap;align-items:center;gap:var(--ddga-space-3)}
.library .library-head {justify-content:space-between;padding-block-end:var(--ddga-space-6);border-block-end:1px solid var(--ddga-color-input)}
.library .library-head a,.library .tools a {color:var(--ddga-text-brand);font-weight:600;padding-inline:var(--ddga-space-2);text-decoration:underline;text-underline-offset:.25rem}
.library .eyebrow{font-size:.8125rem;letter-spacing:.02em;font-weight:600;color:var(--ddga-text-brand)}
.library h1,.library article>h2 {font-size:clamp(1.5rem,3vw,2rem);font-weight:600}
.library :is(.snippet>h3,article>h3,.sample>h3){font-size:1rem;margin-block-start:1.25rem;font-weight:600}
.library article>h2 small {font-size:1.125rem;font-weight:400;color:var(--ddga-text-secondary)}
.library .catalog{display:grid;gap:2rem;grid-template-columns:minmax(14rem,1fr) minmax(0,3fr);margin-block-start:1.5rem}
.library .catalog>aside {display:flex;flex-direction:column;gap:.75rem;position:sticky;top:1rem;max-block-size:calc(100dvh - 2rem);align-self:start}
.library .catalog>aside>nav {overflow:auto;padding:.25rem}
.library .catalog>aside>nav a {display:flex;align-items:center;justify-content:space-between;gap:.5rem;padding:.55rem .625rem;border-radius:var(--ddga-radius-sm);font-size:.9375rem}
.library .catalog>aside>nav a:hover {background:var(--ddga-color-muted)}
.library .catalog>aside>nav a[aria-current] {background:var(--ddga-color-primary);color:var(--ddga-color-primary-foreground);font-weight:600}
.library .catalog>aside>nav a:not([aria-current]) small {color:var(--ddga-text-secondary)}
.library :is(.tools select,.catalog>aside>input,.catalog>aside>select,.library-head button,.snippet button) {border:1px solid var(--ddga-color-input);border-radius:var(--ddga-radius-sm);background:var(--ddga-color-card);padding:.375rem .75rem;color:var(--ddga-text-primary);font-size:.9375rem}
.library :is(.tools select,.library-head button,.snippet button,summary){cursor:pointer}
.library .tools {margin-block:1.25rem}
.library .stage {margin-inline:auto;border:1px solid var(--ddga-color-input);border-radius:var(--ddga-radius-md);background:var(--ddga-color-card)}
.library .sample {min-width:0;padding:clamp(.75rem,2.5vw,1.5rem)}
.library .sample+.sample{border-block-start:1px solid var(--ddga-color-input)}
.library .sample>h3 {margin-block:0 .875rem;color:var(--ddga-text-secondary);font-size:.875rem}
.library .sample>.ddga-button[wire\:click] {margin-block-start:.75rem}
.library .sample .ddga-sidebar-wrapper {height:20rem}
.library .comparison {margin-block-start:.75rem}
.library .comparison summary {font-weight:600;padding-block:.25rem}
.library .comparison a {text-decoration:underline;color:var(--ddga-text-brand)}
.library .comparison p {margin-block:.5rem;font-size:.875rem;color:var(--ddga-text-secondary)}
.library .comparison .pair {display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,18rem),1fr));gap:1rem}
.library .comparison figure {margin:0;min-inline-size:0}
.library .comparison figcaption {font-weight:600;font-size:.875rem;margin-block-end:.375rem}
.library .comparison img {display:block;max-inline-size:100%;block-size:auto;border:1px solid var(--ddga-color-border);border-radius:var(--ddga-radius-sm)}
.library .snippet h3{justify-content:space-between;margin-block-end:.5rem}
.library .snippet pre {padding:var(--ddga-space-4);background:var(--ddga-color-muted);font-size:.875rem;line-height:1.7;white-space:pre-wrap;overflow-wrap:anywhere;border-radius:var(--ddga-radius-md);color:var(--ddga-text-primary)}
.library :is(.snippet code,.property code,.methods){font-family:var(--ddga-font-mono),var(--ddga-font-ar);font-size:.875rem}
.library details,.library .property{padding-block:.625rem;border-block-end:1px solid var(--ddga-color-border)}
.library .property p {font-size:.875rem;color:var(--ddga-text-secondary)}
.library .service-content{display:grid;gap:1.5rem;align-content:start;min-width:0}
.library .service-content .cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(11rem,100%),1fr));gap:1rem}
@media(max-width:800px) {
.library .catalog {grid-template-columns:minmax(0,1fr);gap:1rem}
.library .catalog>aside {position:static;max-block-size:15rem}
.library .catalog>aside>nav {max-height:8rem}
.library .catalog>aside>nav a{min-height:2.75rem}
}
</style>
