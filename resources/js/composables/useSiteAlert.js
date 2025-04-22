// composables/useGlobalAlert.js
import { reactive } from 'vue'

const state = reactive({
	alerts: []
})

let counter = 0;

export function useGlobalAlert () {
	function addAlert(type, message, duration = 5000) {
		const id = counter++;
		const alert = { id, type, message }
		state.alerts.push(alert)

		if (duration !== null) {
			setTimeout(() => removeAlert(id), duration)
		}
	}

	function removeAlert(id) {
		const index = state.alerts.findIndex(a => a.id === id)
		if (index !== -1) state.alerts.splice(index, 1)
	}

	return {
		alerts: state.alerts,
		addAlert,
		removeAlert
	}
}