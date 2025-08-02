// Import all images from resources/images
const images = import.meta.glob('../images/**/*.{jpg,jpeg,png,svg,gif,webp}', { eager: true });

// Make images available globally (optional)
window.images = images;