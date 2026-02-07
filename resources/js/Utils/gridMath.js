/**
 * Grid math utilities — shared between composables.
 * These mirror the PHP Services (SubgridRotator, TileProfileDeriver) exactly.
 */

/**
 * Rotate a square 2D grid 90° clockwise, `times` times.
 */
export function rotateSubgrid(grid, times) {
  let g = grid
  for (let i = 0; i < ((times % 4) + 4) % 4; i++) {
    const n = g.length
    g = Array.from({ length: n }, (_, r) =>
      Array.from({ length: n }, (_, c) => g[n - 1 - c][r])
    )
  }
  return g
}

/**
 * Derive edge profiles from a subgrid.
 * Each edge is split into 3 segments: 'open' if all sub-cells are floor (0), else 'solid'.
 */
export function deriveProfiles(subgrid) {
  const n = subgrid.length
  const seg = n / 3

  const classify = (extract) =>
    [0, 1, 2].map((s) => {
      for (let i = s * seg; i < (s + 1) * seg; i++) {
        if (extract(i) !== 0) return 'solid'
      }
      return 'open'
    })

  return {
    N: classify((i) => subgrid[0][i]),
    S: classify((i) => subgrid[n - 1][i]),
    W: classify((i) => subgrid[i][0]),
    E: classify((i) => subgrid[i][n - 1]),
  }
}

/**
 * Check if two 3-segment profiles match exactly.
 */
export function profilesMatch(a, b) {
  if (!a || !b) return true
  return a[0] === b[0] && a[1] === b[1] && a[2] === b[2]
}

/**
 * Get a tile definition with rotation applied.
 */
export function getRotatedTile(tile, rotation) {
  const subgrid = rotateSubgrid(tile.subgrid, rotation)
  return {
    ...tile,
    subgrid,
    profiles: deriveProfiles(subgrid),
    rotation,
  }
}

/**
 * Direction deltas and opposites for the 4 cardinal edges.
 */
export const DIRS = {
  N: { dq: 0, dr: -1 },
  S: { dq: 0, dr: 1 },
  E: { dq: 1, dr: 0 },
  W: { dq: -1, dr: 0 },
}

export const OPP = { N: 'S', S: 'N', E: 'W', W: 'E' }

/**
 * Color palette for rendering.
 * Uses CSS custom properties so themes can override colors via CSS classes.
 * See resources/css/app.css for theme definitions.
 */
export const COLORS = {
  gridBg: 'var(--dungeon-grid-bg)',
  wall: 'var(--dungeon-wall)',
  floor: 'var(--dungeon-floor)',
  gridLine: 'var(--dungeon-grid-line)',
  hoverOverlay: 'var(--dungeon-hover-overlay)',
  invalidPlacement: 'var(--dungeon-invalid-placement)',
  validPlacement: 'var(--dungeon-valid-placement)',
  valid: 'var(--dungeon-valid)',
  invalid: 'var(--dungeon-invalid)',
  validBg: 'var(--dungeon-valid-bg)',
  invalidBg: 'var(--dungeon-invalid-bg)',
}

/**
 * Available dungeon color themes.
 * Apply a theme by adding its `cssClass` to a parent element wrapping the grid.
 */
export const DUNGEON_THEMES = [
  { id: 'classic', name: 'Classic', cssClass: '' },
  { id: 'cavern', name: 'Cavern', cssClass: 'dungeon-theme-cavern' },
  { id: 'inferno', name: 'Inferno', cssClass: 'dungeon-theme-inferno' },
  { id: 'forest', name: 'Forest', cssClass: 'dungeon-theme-forest' },
  { id: 'ice', name: 'Ice', cssClass: 'dungeon-theme-ice' },
]

/**
 * Get a fill color for a sub-cell.
 */
export function getSubCellFill(isWall) {
  return isWall ? COLORS.wall : COLORS.floor
}
