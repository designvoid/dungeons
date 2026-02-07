# Dungeon Editor UI Redesign

**Date:** 2026-02-07
**Status:** Design Complete

## Overview

Redesign the Dungeon editor to remove custom styling and integrate with the app's standard UI patterns. The editor will use AppLayout, Tailwind utilities, and shadcn/ui components for consistency across the application.

## Goals

- Remove all custom scoped CSS from dungeon components
- Integrate editor with AppLayout (standard header + sidebar navigation)
- Use Tailwind color palette and shadcn/ui components throughout
- Improve editor layout with collapsible palette and slide-out info panel
- Maintain existing functionality (tile placement, validation, SVG rendering)

## Architecture

### Component Structure

```
AppLayout (header + sidebar nav)
  └─ Page content area
      └─ EditorToolbar (sticky top)
      └─ 2-column layout
          ├─ TilePalette (collapsible, ~60px collapsed / ~300px expanded)
          └─ DungeonGrid (flex-1, fills remaining space)
  └─ InfoPanelSheet (overlay, slides from right)
```

### Components

1. **Editor.vue** - Main container wrapped in AppLayout with breadcrumbs
2. **EditorToolbar.vue** (new) - Sticky toolbar with dungeon info and controls
3. **TilePalette.vue** (refactored) - Collapsible sidebar for tile selection
4. **DungeonGrid.vue** (refactored) - SVG canvas with Tailwind colors
5. **InfoPanelSheet.vue** (new) - Sheet drawer for cell information

## Detailed Design

### EditorToolbar Component

A sticky bar positioned below the AppLayout header.

**Layout:**
- **Left side:**
  - Dungeon name (text-lg font-semibold)
  - Grid dimensions badge (e.g., "10×8")
  - Tile count badge
- **Right side:**
  - Save status indicator (Badge component - green "Saved" / amber "Saving" with spinner)
  - Info panel toggle button

**Styling:**
- `border-b`, `bg-background`
- `px-4 py-3`
- `sticky top-0 z-10`

### TilePalette Component

Left sidebar using shadcn/ui `Collapsible` component.

**Collapsed State (~60-80px wide):**
- Tile SVG previews only (~40×40px each)
- Vertical stack with `gap-2`
- Hover shows tile name in tooltip
- Selected tile: `border-primary` and `bg-primary/10`

**Expanded State (~300px wide):**
- Each tile as Card with:
  - SVG preview
  - Tile name
  - Exit summary (e.g., "N-E-S")
- Selected tile shows rotation controls (4 buttons or indicator)
- Scrollable if tiles overflow

**Toggle:**
- Chevron button to expand/collapse
- State persisted to localStorage

**Styling:**
- `border-r`, `bg-card`
- Uses Card components for tile items

### DungeonGrid Component

Main canvas area with SVG rendering.

**Container:**
- Card component, minimal padding
- `flex-1` to fill remaining space
- Centered content

**SVG Color Scheme (Tailwind palette):**
- Grid background: `bg-muted` (gray-50 light / gray-900 dark)
- Walls: gray-800 (light) / gray-200 (dark)
- Floors: gray-100 (light) / gray-800 (dark)
- Grid lines: gray-300 at 20% opacity
- Hover overlay: primary at 20% opacity
- Invalid placement: destructive at 30% with red border
- Valid placement preview: primary at 40% opacity

**Grid Configuration:**
- Cell size: ~56px (maintain current size)
- SVG sub-cell resolution: 6×6 (maintain current resolution)

**Interactions:**
- Click to place tile
- Right-click to remove tile
- Hover shows placement preview
- No keyboard shortcuts

### InfoPanelSheet Component

Slide-out drawer using shadcn/ui `Sheet` component.

**Trigger:**
- Button in EditorToolbar (info icon + "Details" text)

**Content:**
- Cell coordinates badge
- Placed tile info (name, rotation) if cell is occupied
- Edge/exit compatibility indicators
- Empty state message when no cell selected

**Configuration:**
- Slides from right
- Width: ~400px
- Standard Sheet padding and typography
- Manual close via X button or overlay click
- State persisted to sessionStorage

## State Management

**Existing Composables:**
- `useDungeonState` - grid state, tile selection, rotation
- `usePlacementValidator` - placement validation logic

**New State:**
- `paletteExpanded` (boolean, localStorage)
- `infoPanelOpen` (boolean, sessionStorage)
- `selectedCell` (object with col/row, for info panel)

## User Flow

1. User opens editor → AppLayout loads, toolbar shows dungeon info, palette collapsed
2. User clicks palette toggle → Expands to show full tile cards with details
3. User selects tile → Tile highlights in palette, cursor shows preview on grid
4. User hovers grid cell → Shows placement validity with colored overlay
5. User clicks to place → Optimistic update, save indicator shows "Saving..." then "Saved"
6. User clicks info toggle → Sheet slides in showing current/selected cell details
7. User right-clicks cell → Removes tile with optimistic update

## Error Handling

- **Failed placement:** Toast notification using shadcn/ui toast
- **Network errors:** Error alert displayed in toolbar
- **Optimistic updates:** Rollback on failure with error message

## File Structure

```
resources/js/pages/Dungeons/
  ├── Editor.vue (refactored with AppLayout)
  └── components/ (new directory)
      ├── EditorToolbar.vue (new)
      ├── TilePalette.vue (refactored)
      ├── DungeonGrid.vue (refactored colors only)
      └── InfoPanelSheet.vue (new)

resources/js/components/Dungeon/ (old, to be removed/moved)
  ├── TilePalette.vue (move to pages/Dungeons/components/)
  ├── DungeonGrid.vue (move to pages/Dungeons/components/)
  └── InfoPanel.vue (replace with InfoPanelSheet.vue)
```

## Implementation Steps

### Phase 1: Setup & Structure
1. Create `resources/js/pages/Dungeons/components/` directory
2. Create EditorToolbar.vue component
3. Create InfoPanelSheet.vue component
4. Move and refactor TilePalette.vue
5. Move and refactor DungeonGrid.vue

### Phase 2: Editor.vue Refactor
1. Wrap content in AppLayout
2. Add breadcrumbs (Dungeons → [Dungeon Name])
3. Remove all custom scoped styles
4. Integrate EditorToolbar component
5. Set up 2-column layout with Tailwind flex

### Phase 3: Component Styling
1. Update TilePalette to use Collapsible component
2. Implement collapsed/expanded states with localStorage
3. Convert all inline styles to Tailwind utilities
4. Update DungeonGrid colors to Tailwind palette
5. Implement InfoPanelSheet with Sheet component

### Phase 4: State & Interactions
1. Add paletteExpanded state with localStorage persistence
2. Add infoPanelOpen state with sessionStorage persistence
3. Add selectedCell tracking for info panel
4. Wire up toolbar buttons (info toggle)
5. Test optimistic updates and error handling

### Phase 5: Testing & Polish
1. Test tile placement/removal functionality
2. Verify palette collapse/expand persists
3. Check info panel shows correct data
4. Test responsive behavior
5. Verify save indicators work correctly
6. Test error states and rollback

## Migration Notes

**Remove:**
- All `<style scoped>` blocks from dungeon components
- Custom color constants (replace with Tailwind)
- Custom font families (Palatino, serif fonts)
- Keyboard shortcut handlers (R, Esc, etc.)

**Update:**
- Color constants in `gridMath.js` to Tailwind values
- Component imports to use new file locations

**Preserve:**
- All SVG rendering logic
- Tile placement and validation logic
- Grid math utilities
- Rotation logic
- Optimistic update patterns

## Testing Considerations

- Tile placement works correctly with new styling
- Tile removal works correctly
- Palette state persists across page reloads
- Info panel state persists in session
- Validation overlays display correctly
- Save status updates appropriately
- Error handling works (network failures, invalid placements)
- Responsive behavior (minimum width ~1024px recommended)
- Dark mode compatibility

## Success Criteria

- ✅ No custom scoped CSS in any dungeon component
- ✅ Editor integrated with AppLayout
- ✅ All components use Tailwind utilities
- ✅ shadcn/ui components used throughout (Sheet, Card, Badge, Button, Collapsible)
- ✅ Palette collapses/expands with state persistence
- ✅ Info panel slides out on demand
- ✅ Grid colors use Tailwind palette
- ✅ All existing functionality preserved (placement, validation, save)
- ✅ Consistent visual style with rest of application
- ✅ Tests pass

## Future Enhancements

(Not in scope for this redesign)
- Mobile/tablet responsive layout
- Undo/redo functionality
- Tile search/filter in palette
- Grid zoom controls
- Export/share dungeon feature
