<script setup>
import { computed } from 'vue'
import { COLORS, getSubCellFill } from '@/Utils/gridMath'

const props = defineProps({
  grid: Array,
  gridCols: Number,
  gridRows: Number,
  cellSize: { type: Number, default: 56 },
  subResolution: { type: Number, default: 6 },
  hover: Object,
  selectedTile: Object,
  hoverResult: Object,
})

const emit = defineEmits(['hoverCell', 'leaveCell', 'placeCell', 'removeCell'])

const C = COLORS
const subPx = computed(() => props.cellSize / props.subResolution)

function getSubgridRects(subgrid, x, y, opacity = 1, isPreview = false) {
  const rects = []
  const sp = subPx.value
  for (let r = 0; r < props.subResolution; r++) {
    for (let c = 0; c < props.subResolution; c++) {
      const isWall = subgrid[r][c] === 1
      rects.push({
        key: `${r}-${c}`,
        x: x + c * sp + 0.25,
        y: y + r * sp + 0.25,
        w: sp - 0.5,
        h: sp - 0.5,
        fill: getSubCellFill(isWall, r, c),
        opacity: isPreview ? 0.5 : opacity,
        rx: isWall ? 0 : 0.5,
      })
    }
  }
  return rects
}

function getEdgeIndicators(edges, cellX, cellY) {
  if (!edges) return []
  const indicators = []
  const len = props.cellSize * 0.4
  const off = 2
  const cs = props.cellSize
  const mid = cs / 2

  const positions = {
    N: { x1: cellX + mid - len/2, y1: cellY + off, x2: cellX + mid + len/2, y2: cellY + off },
    S: { x1: cellX + mid - len/2, y1: cellY + cs - off, x2: cellX + mid + len/2, y2: cellY + cs - off },
    W: { x1: cellX + off, y1: cellY + mid - len/2, x2: cellX + off, y2: cellY + mid + len/2 },
    E: { x1: cellX + cs - off, y1: cellY + mid - len/2, x2: cellX + cs - off, y2: cellY + mid + len/2 },
  }

  for (const [dir, status] of Object.entries(edges)) {
    if (status === 'wall') continue
    const pos = positions[dir]
    const color = status === 'connected' ? C.valid
      : (status === 'conflict' || status === 'edge_open') ? C.invalid
      : '#666'
    indicators.push({ ...pos, color })
  }
  return indicators
}

const interactionCells = computed(() => {
  const cells = []
  for (let r = 0; r < props.gridRows; r++)
    for (let c = 0; c < props.gridCols; c++)
      cells.push({ r, c })
  return cells
})
</script>

<template>
  <div class="grid-area">
    <svg
      :width="gridCols * cellSize + 2"
      :height="gridRows * cellSize + 2"
      :viewBox="`-1 -1 ${gridCols * cellSize + 2} ${gridRows * cellSize + 2}`"
      class="grid-svg"
    >
      <!-- Background -->
      <rect x="0" y="0" :width="gridCols * cellSize" :height="gridRows * cellSize" :fill="C.gridBg" rx="4" />

      <!-- Grid lines -->
      <line
        v-for="i in gridCols + 1" :key="'v' + i"
        :x1="(i-1) * cellSize" y1="0"
        :x2="(i-1) * cellSize" :y2="gridRows * cellSize"
        :stroke="C.gridLine" stroke-width="0.5"
      />
      <line
        v-for="i in gridRows + 1" :key="'h' + i"
        x1="0" :y1="(i-1) * cellSize"
        :x2="gridCols * cellSize" :y2="(i-1) * cellSize"
        :stroke="C.gridLine" stroke-width="0.5"
      />

      <!-- Placed tiles -->
      <template v-for="(row, r) in grid" :key="'row' + r">
        <template v-for="(cell, c) in row" :key="'cell' + r + '-' + c">
          <g v-if="cell">
            <rect
              v-for="sub in getSubgridRects(cell.subgrid, c * cellSize, r * cellSize)"
              :key="sub.key"
              :x="sub.x" :y="sub.y" :width="sub.w" :height="sub.h"
              :fill="sub.fill" :opacity="sub.opacity" :rx="sub.rx"
            />
          </g>
        </template>
      </template>

      <!-- Hover preview -->
      <g v-if="hover && selectedTile">
        <rect
          :x="hover.col * cellSize" :y="hover.row * cellSize"
          :width="cellSize" :height="cellSize"
          :fill="hoverResult.valid ? C.validBg : C.invalidBg"
          :stroke="hoverResult.valid ? C.valid : C.invalid"
          stroke-width="1.5"
          :stroke-dasharray="hoverResult.valid ? 'none' : '4,3'"
          rx="2"
        />
        <rect
          v-for="sub in getSubgridRects(selectedTile.subgrid, hover.col * cellSize, hover.row * cellSize, 0.5, true)"
          :key="'p' + sub.key"
          :x="sub.x" :y="sub.y" :width="sub.w" :height="sub.h"
          :fill="sub.fill" :opacity="sub.opacity" :rx="sub.rx"
        />
        <line
          v-for="(ind, idx) in getEdgeIndicators(hoverResult.edges, hover.col * cellSize, hover.row * cellSize)"
          :key="'ei' + idx"
          :x1="ind.x1" :y1="ind.y1" :x2="ind.x2" :y2="ind.y2"
          :stroke="ind.color" stroke-width="2.5" stroke-linecap="round" opacity="0.9"
        />
      </g>

      <!-- Interaction layer -->
      <rect
        v-for="pos in interactionCells"
        :key="'int' + pos.r + '-' + pos.c"
        :x="pos.c * cellSize" :y="pos.r * cellSize"
        :width="cellSize" :height="cellSize"
        fill="transparent"
        :style="{ cursor: selectedTile ? 'pointer' : 'default' }"
        @mouseenter="emit('hoverCell', pos.c, pos.r)"
        @mouseleave="emit('leaveCell')"
        @click="emit('placeCell', pos.c, pos.r)"
        @contextmenu.prevent="emit('removeCell', pos.c, pos.r)"
      />
    </svg>
  </div>
</template>

<style scoped>
.grid-area {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: auto;
  padding: 20px;
}
.grid-svg {
  filter: drop-shadow(0 0 40px rgba(201,169,110,0.05));
}
</style>
