import assert from 'node:assert/strict'
import fs from 'node:fs'
import path from 'node:path'
import test from 'node:test'

const frontendRoot = path.resolve(import.meta.dirname, '..')

test('main.css defines .sr-only so screen-reader labels do not overflow GovBR-DS circle buttons', () => {
  const mainCss = fs.readFileSync(path.join(frontendRoot, 'src/assets/main.css'), 'utf8')
  assert.match(mainCss, /\.sr-only\s*\{/)
})

test('main.js imports @govbr-ds/core and @fortawesome/fontawesome-free', () => {
  const mainJs = fs.readFileSync(path.join(frontendRoot, 'src/main.js'), 'utf8')
  assert.match(mainJs, /@govbr-ds\/core\/dist\/core\.min\.css/)
  assert.match(mainJs, /@fortawesome\/fontawesome-free\/css\/all\.min\.css/)
})
