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
 * Simplified with better contrast - warm floors, dark walls.
 */
export const COLORS = {
  // Simplified color scheme with better contrast
  gridBg: 'rgb(249 250 251)', // gray-50 (light mode)
  gridBgDark: 'rgb(17 24 39)', // gray-900 (dark mode)
  wall: 'rgb(55 65 81)', // gray-700 - simplified single color
  wallLight: 'rgb(55 65 81)', // same as wall for consistency
  wallDark: 'rgb(229 231 235)', // gray-200 (dark mode)
  floor: 'rgb(254 243 199)', // amber-100 - warm, visible floor
  floorDark: 'rgb(31 41 55)', // gray-800 (dark mode)
  floorGlow: 'rgb(254 243 199)', // same as floor for consistency
  gridLine: 'rgba(156, 163, 175, 0.3)', // gray-400 at 30% opacity - more visible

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
 * Get a fill color for a sub-cell - simplified single color per type.
 */
export function getSubCellFill(isWall, r, c) {
  return isWall ? COLORS.wall : COLORS.floor
}
