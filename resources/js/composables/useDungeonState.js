import { ref, computed } from 'vue'
import { rotateSubgrid, deriveProfiles } from '@/Utils/gridMath'

/**
 * Core dungeon editor state.
 *
 * @param {Array} tileDefinitions - Tile definitions from server props
 * @param {Object|null} existingDungeon - Existing dungeon data (null for new)
 */
export function useDungeonState(tileDefinitions, existingDungeon) {
  const gridCols = existingDungeon?.grid_cols ?? 10
  const gridRows = existingDungeon?.grid_rows ?? 8

  const grid = ref(buildInitialGrid(existingDungeon, gridCols, gridRows, tileDefinitions))
  const selectedId = ref(null)
  const rotation = ref(0)
  const hover = ref(null)
  const placedCount = ref(countPlaced(existingDungeon))

  const selectedTile = computed(() => {
    const base = tileDefinitions.find((t) => t.id === selectedId.value)
    if (!base) return null
    const subgrid = rotateSubgrid(base.subgrid, rotation.value)
    return {
      ...base,
      subgrid,
      profiles: deriveProfiles(subgrid),
      rotation: rotation.value,
    }
  })

  function selectTile(id) {
    if (selectedId.value === id) {
      selectedId.value = null
    } else {
      selectedId.value = id
      rotation.value = 0
    }
  }

  function setRotation(r) {
    rotation.value = r
  }

  function cycleRotation() {
    rotation.value = (rotation.value + 1) % 4
  }

  function clearSelection() {
    selectedId.value = null
    rotation.value = 0
  }

  function clearAll() {
    grid.value = Array.from({ length: gridRows }, () => Array(gridCols).fill(null))
    placedCount.value = 0
  }

  return {
    grid,
    gridCols,
    gridRows,
    selectedId,
    rotation,
    hover,
    placedCount,
    selectedTile,
    selectTile,
    setRotation,
    cycleRotation,
    clearSelection,
    clearAll,
  }
}

/**
 * Rebuild the 2D grid array from the dungeon's sparse grid_state.
 */
function buildInitialGrid(dungeon, cols, rows, tiles) {
  const grid = Array.from({ length: rows }, () => Array(cols).fill(null))

  if (!dungeon?.grid_state) return grid

  const state = typeof dungeon.grid_state === 'string'
    ? JSON.parse(dungeon.grid_state)
    : dungeon.grid_state

  for (const [key, data] of Object.entries(state)) {
    const [col, row] = key.split(',').map(Number)
    if (row >= rows || col >= cols) continue

    const tileDef = tiles.find((t) => t.id === data.tile_id)
    if (!tileDef) continue

    const subgrid = rotateSubgrid(tileDef.subgrid, data.rotation)
    grid[row][col] = {
      ...tileDef,
      subgrid,
      profiles: deriveProfiles(subgrid),
      rotation: data.rotation,
    }
  }

  return grid
}

function countPlaced(dungeon) {
  if (!dungeon?.grid_state) return 0
  const state = typeof dungeon.grid_state === 'string'
    ? JSON.parse(dungeon.grid_state)
    : dungeon.grid_state
  return Object.keys(state).length
}
