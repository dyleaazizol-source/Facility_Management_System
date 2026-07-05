/**
 * Updates the dropdown element selection and highlights the active card interface
 * @param {string|number} facilityId
 */
function selectFacility(facilityId) {
    // Sync the dropdown menu value
    const dropdown = document.getElementById('FacilityID');
    if (dropdown) {
        dropdown.value = facilityId;
    }

    // Clear active selection states across all choice cards
    clearCardSelection();

    // Highlight the targeted container item
    const targetCard = document.getElementById('card-' + facilityId);
    if (targetCard) {
        targetCard.classList.add('selected');
    }
}

/**
 * Syncs the card highlights backwards when changes occur directly inside the dropdown selection input
 * @param {string} dropdownValue
 */
function syncCardSelection(dropdownValue) {
    clearCardSelection();

    if (dropdownValue) {
        const targetCard = document.getElementById('card-' + dropdownValue);
        if (targetCard) {
            targetCard.classList.add('selected');
        }
    }
}

/**
 * Helper to remove 'selected' visibility classes across the facility items wrapper grid
 */
function clearCardSelection() {
    document.querySelectorAll('.facility-visual-card').forEach(card => {
        card.classList.remove('selected');
    });
}
