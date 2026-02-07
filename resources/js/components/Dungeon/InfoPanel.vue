<script setup>
import { COLORS } from '@/Utils/gridMath'

const props = defineProps({
  hover: Object,
  grid: Array,
})

const C = COLORS

function getHoveredTile() {
  if (!props.hover) return null
  return props.grid[props.hover.row]?.[props.hover.col] || null
}
</script>

<template>
  <div class="info-panel">
    <div class="section-title">How It Works</div>
    <p>
      Each tile edge has a <strong>3-segment profile</strong> — solid or open per segment.
      Tiles connect only when adjacent profiles match exactly.
    </p>

    <div class="legend">
      <div class="legend-title">EDGE INDICATORS</div>
      <div class="legend-item">
        <div class="legend-line" :style="{ background: C.valid }"></div>
        <span>Connected — profiles match</span>
      </div>
      <div class="legend-item">
        <div class="legend-line" :style="{ background: C.invalid }"></div>
        <span>Conflict — profiles differ</span>
      </div>
      <div class="legend-item">
        <div class="legend-line" style="background: #666"></div>
        <span>Open — awaiting neighbor</span>
      </div>
    </div>

    <div class="info-card">
      <div class="card-title">HALF-TILE DEMO</div>
      <div class="card-body">
        Try placing two <strong>Half Corridors</strong> facing each other — they create one
        continuous passage through the seam. Same for <strong>Half Rooms</strong> extending to edges.
      </div>
    </div>

    <div class="info-card">
      <div class="card-title">PROFILES</div>
      <div class="card-body">
        Each edge is split into 3 segments. A segment is
        <span class="floor-dot">■ open</span> if those sub-cells are all floor, otherwise
        <span class="wall-dot">■ solid</span>. Two edges match iff all 3 segments agree.
      </div>
    </div>

    <!-- Hovered placed tile -->
    <div v-if="getHoveredTile()" class="info-card" style="margin-top: 12px">
      <div class="card-title">CELL ({{ hover.col }}, {{ hover.row }})</div>
      <div class="hovered-name">{{ getHoveredTile().name }}</div>
      <div v-for="d in ['N', 'E', 'S', 'W']" :key="d" class="profile-row">
        <span class="dir-label">{{ d }}: </span>
        <span
          v-for="(s, i) in getHoveredTile().profiles[d]"
          :key="i"
          class="seg-dot"
          :class="s"
        />
      </div>
    </div>
  </div>
</template>

<style scoped>
.info-panel {
  width: 220px;
  border-left: 1px solid #1e1e30;
  background: #101018;
  padding: 16px;
  font-size: 11px;
  overflow-y: auto;
  flex-shrink: 0;
  color: #b0b0cc;
}
.section-title {
  font-size: 10px;
  color: #666680;
  text-transform: uppercase;
  letter-spacing: 0.1em;
  margin-bottom: 8px;
}
p { margin-bottom: 12px; line-height: 1.6; }
p strong, .card-body strong { color: #c9a96e; }

.legend { margin-bottom: 16px; }
.legend-title { font-size: 10px; color: #666680; margin-bottom: 4px; }
.legend-item { display: flex; align-items: center; gap: 6px; margin-bottom: 4px; }
.legend-line { width: 16px; height: 3px; border-radius: 2px; }
.legend-item span { font-size: 10px; color: #666680; }

.info-card {
  padding: 10px;
  background: rgba(201,169,110,0.04);
  border: 1px solid #1e1e30;
  border-radius: 6px;
  margin-bottom: 12px;
}
.card-title { font-size: 10px; color: #c9a96e; margin-bottom: 4px; }
.card-body { font-size: 10px; line-height: 1.6; color: #666680; }
.floor-dot { color: #c9a96e; }
.wall-dot { color: #2a2a3e; }

.hovered-name { font-size: 11px; color: #b0b0cc; margin-bottom: 4px; }
.profile-row {
  font-family: 'JetBrains Mono', monospace;
  font-size: 9px;
  line-height: 1.8;
}
.dir-label { color: #666680; }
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
