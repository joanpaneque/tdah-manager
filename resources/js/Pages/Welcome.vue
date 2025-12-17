<script setup>
import { ref, onMounted, onUnmounted } from 'vue'

const blobs = ref([
    { id: 1, x: 100, y: 100, size: 120, text: 'Blob 1', color: 'hsl(0, 70%, 60%)' },
    { id: 2, x: 300, y: 150, size: 100, text: 'Blob 2', color: 'hsl(60, 70%, 60%)' },
    { id: 3, x: 500, y: 200, size: 140, text: 'Blob 3', color: 'hsl(120, 70%, 60%)' },
    { id: 4, x: 200, y: 350, size: 90, text: 'Blob 4', color: 'hsl(180, 70%, 60%)' },
    { id: 5, x: 450, y: 400, size: 110, text: 'Blob 5', color: 'hsl(240, 70%, 60%)' },
    { id: 6, x: 700, y: 300, size: 130, text: 'Blob 6', color: 'hsl(300, 70%, 60%)' },
    { id: 7, x: 150, y: 500, size: 95, text: 'Blob 7', color: 'hsl(30, 70%, 60%)' },
    { id: 8, x: 600, y: 550, size: 115, text: 'Blob 8', color: 'hsl(90, 70%, 60%)' },
])

// Camera system
const cameraX = ref(0)
const cameraY = ref(0)
const isDragging = ref(false)
const dragStart = ref({ x: 0, y: 0 })
const cameraStart = ref({ x: 0, y: 0 })

// Physics constants
const centerX = ref(0)
const centerY = ref(0)
const attractionStrength = 0.02
const friction = 0.95

// Velocities for smooth movement
const velocities = ref({})

onMounted(() => {
    // Initialize velocities
    blobs.value.forEach(blob => {
        velocities.value[blob.id] = { vx: 0, vy: 0 }
    })

    // Set center point (middle of viewport)
    const updateCenter = () => {
        centerX.value = window.innerWidth / 2
        centerY.value = window.innerHeight / 2
    }
    updateCenter()
    window.addEventListener('resize', updateCenter)

    // Animation loop for physics
    let animationId
    const animate = () => {
        blobs.value.forEach(blob => {
            const vel = velocities.value[blob.id]
            
            // Calculate distance to center (in world coordinates)
            const worldX = blob.x - cameraX.value
            const worldY = blob.y - cameraY.value
            const dx = centerX.value - worldX
            const dy = centerY.value - worldY
            
            // Apply attraction force
            vel.vx += dx * attractionStrength
            vel.vy += dy * attractionStrength
            
            // Apply friction
            vel.vx *= friction
            vel.vy *= friction
            
            // Update position
            blob.x += vel.vx
            blob.y += vel.vy
        })
        
        animationId = requestAnimationFrame(animate)
    }
    animate()

    return () => {
        window.removeEventListener('resize', updateCenter)
        cancelAnimationFrame(animationId)
    }
})

const startDrag = (event) => {
    isDragging.value = true
    dragStart.value = { x: event.clientX, y: event.clientY }
    cameraStart.value = { x: cameraX.value, y: cameraY.value }
    event.preventDefault()
}

const onDrag = (event) => {
    if (isDragging.value) {
        const dx = event.clientX - dragStart.value.x
        const dy = event.clientY - dragStart.value.y
        cameraX.value = cameraStart.value.x + dx
        cameraY.value = cameraStart.value.y + dy
    }
}

const stopDrag = () => {
    isDragging.value = false
}
</script>

<template>
    <div
        class="w-full h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 dark:from-gray-950 dark:via-gray-900 dark:to-gray-950 relative overflow-hidden cursor-grab active:cursor-grabbing"
        @mousedown="startDrag"
        @mousemove="onDrag"
        @mouseup="stopDrag"
        @mouseleave="stopDrag"
    >
        <svg
            class="absolute inset-0 w-full h-full pointer-events-none"
            :style="{
                transform: `translate(${cameraX}px, ${cameraY}px)`,
            }"
        >
            <defs>
                <!-- Blob filter for agar.io style -->
                <filter id="blob-shadow" x="-50%" y="-50%" width="200%" height="200%">
                    <feGaussianBlur in="SourceAlpha" stdDeviation="4" result="blur" />
                    <feOffset in="blur" dx="0" dy="2" result="offsetBlur" />
                    <feComponentTransfer in="offsetBlur">
                        <feFuncA type="linear" slope="0.3" />
                    </feComponentTransfer>
                    <feMerge>
                        <feMergeNode />
                        <feMergeNode in="SourceGraphic" />
                    </feMerge>
                </filter>
                
                <!-- Gradient definitions for each blob -->
                <radialGradient
                    v-for="blob in blobs"
                    :key="`gradient-${blob.id}`"
                    :id="`gradient-${blob.id}`"
                    cx="30%"
                    cy="30%"
                >
                    <stop offset="0%" :stop-color="blob.color" stop-opacity="1" />
                    <stop offset="100%" :stop-color="blob.color" stop-opacity="0.6" />
                </radialGradient>
            </defs>
            
            <!-- Render blobs -->
            <g v-for="blob in blobs" :key="blob.id">
                <!-- Main blob circle -->
                <circle
                    :cx="blob.x"
                    :cy="blob.y"
                    :r="blob.size / 2"
                    :fill="`url(#gradient-${blob.id})`"
                    filter="url(#blob-shadow)"
                    class="transition-all duration-75"
                />
                
                <!-- Inner highlight for 3D effect -->
                <circle
                    :cx="blob.x - blob.size * 0.15"
                    :cy="blob.y - blob.size * 0.15"
                    :r="blob.size * 0.3"
                    fill="rgba(255, 255, 255, 0.3)"
                    class="transition-all duration-75"
                />
            </g>
        </svg>
        
        <!-- Text labels (rendered separately for better readability) -->
        <div
            v-for="blob in blobs"
            :key="`text-${blob.id}`"
            :style="{
                left: `${blob.x - cameraX}px`,
                top: `${blob.y - cameraY}px`,
                transform: 'translate(-50%, -50%)',
                fontSize: `${Math.max(12, blob.size / 8)}px`,
            }"
            class="absolute flex items-center justify-center text-white font-bold select-none pointer-events-none drop-shadow-lg"
        >
            {{ blob.text }}
        </div>
    </div>
</template>
