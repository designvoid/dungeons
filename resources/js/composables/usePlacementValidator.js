import { computed } from 'vue'
import { DIRS, OPP, profilesMatch } from '@/Utils/gridMath'

/**
 * Client-side placement validation.
 * Mirrors PlacementValidator.php exactly for optimistic feedback.
 *
 * @param {Ref} grid - 2D grid array
 * @param {Ref} hover - Current hover position { col, row } or null
 * @param {ComputedRef} selectedTile - Currently selected tile with rotation applied
 * @param {number} gridCols
 * @param {number} gridRows
 * @param {Ref} placedCount
 */
export function usePlacementValidator(grid, hover, selectedTile, gridCols, gridRows, placedCount) {
  function checkPlacement(col, row, tile) {
    if (!tile) return { valid: false, edges: {} }
    if (col < 0 || col >= gridCols || row < 0 || row >= gridRows) return { valid: false, edges: {} }
    if (grid.value[row][col] !== null) return { valid: false, edges: {} }

    const edges = {}
    let hasConflict = false
    let hasConnection = false

    for (const [dir, { dq, dr }] of Object.entries(DIRS)) {
      const nc = col + dq
      const nr = row + dr
      const myProfile = tile.profiles[dir]

      // Map boundary
      if (nc < 0 || nc >= gridCols || nr < 0 || nr >= gridRows) {
        const isWall = myProfile.every((s) => s === 'solid')
        if (!isWall) {
          edges[dir] = 'edge_open'
          hasConflict = true
        } else {
          edges[dir] = 'wall'
        }
        continue
      }

      // Empty neighbour
      const neighbor = grid.value[nr][nc]
      if (!neighbor) {
        edges[dir] = myProfile.some((s) => s === 'open') ? 'open_unmatched' : 'wall'
        continue
      }

      // Occupied neighbour — check profile match
      const neighborProfile = neighbor.profiles[OPP[dir]]
      const match = profilesMatch(myProfile, neighborProfile)
      const hasOpen = myProfile.some((s) => s === 'open')

      if (match && hasOpen) {
        edges[dir] = 'connected'
        hasConnection = true
      } else if (match) {
        edges[dir] = 'wall'
      } else {
        edges[dir] = 'conflict'
        hasConflict = true
      }
    }

    const isFirstTile = placedCount.value === 0
    const valid = !hasConflict && (isFirstTile || hasConnection)

    return { valid, edges }
  }

  const hoverResult = computed(() => {
    if (!hover.value || !selectedTile.value) return { valid: false, edges: {} }
    return checkPlacement(hover.value.col, hover.value.row, selectedTile.value)
  })

  return {
    checkPlacement,
    hoverResult,
  }
}
