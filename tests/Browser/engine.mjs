import { chromium, firefox, webkit } from 'playwright'

export const engine = process.env.DGA_BROWSER || 'chromium'
const supported = { chromium, firefox, webkit }
if (!Object.hasOwn(supported, engine)) throw new Error('Unknown Playwright browser ' + engine)
export const launchBrowser = () => supported[engine].launch()
