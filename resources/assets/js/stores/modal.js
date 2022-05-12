Alpine.store('modal', {
    isOpen: false,
    close() {
        this.isOpen = false
    },
    open() {
        this.isOpen = true
    }
})
