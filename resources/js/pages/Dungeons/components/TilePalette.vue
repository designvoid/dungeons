<script setup>
import { computed } from 'vue'
import { rotateSubgrid, deriveProfiles, COLORS } from '@/Utils/gridMath'

const props = defineProps({
  tiles: Array,
  selectedId: String,
  rotation: Number,
  selectedTile: Object,
})

const emit = defineEmits(['select', 'setRotation'])

const C = COLORS

function getPalettePreview(tile) {
  return props.selectedId === tile.id
    ? rotateSubgrid(tile.subgrid, props.rotation)
    : tile.subgrid
}

function getProfileSummary(tile) {
  const rot = props.selectedId === tile.id ? props.rotation : 0
  const subgrid = rotateSubgrid(tile.subgrid, rot)
  const profiles = deriveProfiles(subgrid)
  const dirs = ['N', 'E', 'S', 'W'].filter((d) => profiles[d].some((s) => s === 'open'))
  return dirs.join('') || '—'
}
</script>

<template>
  <div class="palette">
    <div class="palette-header">Tile Palette</div>

    <div
      v-for="tile in tiles"
      :key="tile.id"
      class="tile-item"
      :class="{ selected: selectedId === tile.id }"
      @click="emit('select', tile.id)"
    >
      <svg width="36" height="36" viewBox="0 0 36 36">
        <rect width="36" height="36" :fill="C.gridBg" rx="3" />
        <template v-for="(row, r) in getPalettePreview(tile)" :key="r">
          <rect
            v-for="(cell, c) in row"
            :key="`${r}-${c}`"
            :x="c * 6" :y="r * 6"
            width="5.5" height="5.5"
            :fill="cell === 1 ? C.wall : C.floor"
            :rx="cell === 0 ? 0.5 : 0"
          />
        </template>
      </svg>
      <div>
        <div class="tile-name" :class="{ active: selectedId === tile.id }">{{ tile.name }}</div>
        <div class="tile-desc">{{ tile.description || `Opens: ${getProfileSummary(tile)}` }}</div>
      </div>
    </div>

    <!-- Rotation controls -->
    <div v-if="selectedTile" class="rotation-panel">
      <div class="label">ROTATION</div>
      <div class="rotation-btns">
        <button
          v-for="r in [0, 1, 2, 3]"
          :key="r"
          class="rot-btn"
          :class="{ active: rotation === r }"
          @click="emit('setRotation', r)"
        >{{ r * 90 }}°</button>
      </div>

      <div class="profiles-section">
        <div class="profiles-label">EDGE PROFILES</div>
        <div v-for="d in ['N', 'E', 'S', 'W']" :key="d" class="profile-row">
          <span class="dir-label">{{ d }}:</span>
          <span
            v-for="(s, i) in selectedTile.profiles[d]"
            :key="i"
            class="seg-dot"
            :class="s"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.palette {
  width: 200px;
  border-right: 1px solid var(--df-border, #1e1e30);
  background: var(--df-panel, #101018);
  overflow-y: auto;
  padding: 8px 0;
  flex-shrink: 0;
}
.palette-header {
  padding: 4px 12px 8px;
  font-size: 10px;
  color: #666680;
  text-transform: uppercase;
  letter-spacing: 0.1em;
}
.tile-item {
  padding: 6px 12px;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 10px;
  border-left: 3px solid transparent;
  transition: background 0.15s;
}
.tile-item:hover { background: rgba(255,255,255,0.03); }
.tile-item.selected {
  background: rgba(201,169,110,0.1);
  border-left-color: #c9a96e;
}
.tile-name { font-size: 12px; color: #b0b0cc; }
.tile-name.active { font-weight: 600; color: #c9a96e; }
.tile-desc { font-size: 9px; color: #666680; }

.rotation-panel {
  margin: 12px;
  padding: 8px;
  background: rgba(201,169,110,0.06);
  border: 1px solid #1e1e30;
  border-radius: 6px;
}
.label, .profiles-label { color: #666680; font-size: 10px; margin-bottom: 4px; }
.rotation-btns { display: flex; gap: 4px; }
.rot-btn {
  width: 28px; height: 28px;
  border: 1px solid #1e1e30;
  background: transparent;
  color: #666680;
  border-radius: 4px;
  cursor: pointer;
  font-size: 11px;
  font-family: inherit;
}
.rot-btn.active {
  border-color: #c9a96e;
  background: rgba(201,169,110,0.15);
  color: #c9a96e;
}
.profiles-section { margin-top: 8px; }
.profile-row {
  font-family: 'JetBrains Mono', monospace;
  font-size: 9px;
  line-height: 1.8;
  color: #b0b0cc;
}
.dir-label { color: #666680; width: 14px; display: inline-block; }
.seg-dot {
  display: inline-block;
  width: 10px; height: 10px;
  border-radius: 2px;
  margin-right: 2px;
  vertical-align: middle;
}
.seg-dot.open { background: #c9a96e; border: 1px solid #a8884a; }
.seg-dot.solid { background: #2a2a3e; border: 1px solid #444; }
</style>
