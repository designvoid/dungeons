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
 * Updated to use Tailwind palette.
 */
export const COLORS = {
  // Updated to use Tailwind palette
  gridBg: 'rgb(249 250 251)', // gray-50 (light mode)
  gridBgDark: 'rgb(17 24 39)', // gray-900 (dark mode)
  wall: 'rgb(31 41 55)', // gray-800 (light)
  wallLight: 'rgb(75 85 99)', // gray-600 (lighter wall variation)
  wallDark: 'rgb(229 231 235)', // gray-200 (dark)
  floor: 'rgb(243 244 246)', // gray-100 (light)
  floorDark: 'rgb(31 41 55)', // gray-800 (dark)
  floorGlow: 'rgb(229 231 235)', // gray-200 (highlighted floor variation)
  gridLine: 'rgba(209, 213, 219, 0.2)', // gray-300 at 20% opacity

  // Use actual RGB values for SVG compatibility
  hoverOverlay: 'rgba(59, 130, 246, 0.2)', // blue-500 at 20%
  invalidPlacement: 'rgba(239, 68, 68, 0.3)', // red-500 at 30%
  validPlacement: 'rgba(34, 197, 94, 0.4)', // green-500 at 40%

  // Backward compatibility for existing code
  valid: 'rgb(34 197 94)', // green-500
  invalid: 'rgb(239 68 68)', // red-500
  validBg: 'rgba(34, 197, 94, 0.1)', // green-500 at 10%
  invalidBg: 'rgba(239, 68, 68, 0.1)', // red-500 at 10%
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
