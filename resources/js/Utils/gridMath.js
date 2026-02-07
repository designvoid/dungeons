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
 */
export const COLORS = {
  bg: '#0d0d12',
  gridBg: '#13131d',
  gridLine: '#1e1e30',
  wall: '#2a2a3e',
  wallLight: '#353550',
  floor: '#c9a96e',
  floorDark: '#a8884a',
  floorGlow: '#e0c080',
  valid: '#2ecc71',
  invalid: '#e74c3c',
  validBg: 'rgba(46,204,113,0.08)',
  invalidBg: 'rgba(231,76,60,0.08)',
  accent: '#c9a96e',
  textDim: '#666680',
  text: '#b0b0cc',
  panelBg: '#101018',
  panelBorder: '#1e1e30',
}

/**
 * Get a fill color for a sub-cell with slight variation.
 */
export function getSubCellFill(isWall, r, c) {
  if (isWall) {
    const shade = (r * 7 + c * 13) % 3
    return shade === 0 ? COLORS.wall : shade === 1 ? COLORS.wallLight : '#2f2f48'
  }
  const shade = (r * 11 + c * 7) % 3
  return shade === 0 ? COLORS.floor : shade === 1 ? COLORS.floorDark : COLORS.floorGlow
}
