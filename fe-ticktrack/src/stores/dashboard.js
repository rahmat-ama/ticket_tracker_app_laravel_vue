// TODO: Import necessary dependencies
// Hint: You'll need pinia, axios, and error helper
import { defineStore } from "pinia"
import { axiosInstance } from "@/plugins/axios"
import { handleError } from "@/helpers/errorHelper"
import { TimeScale } from "chart.js"


export const useDashboardStore = defineStore("dashboard", {
    state: () => ({
        statistic: null,
        loading: false,
        error: null,
        success: null
    }),

    actions: {
        async fetchStatistics() {
            this.loading = true

            try {
                const response = await axiosInstance.get('dashboard/stats')

                this.statistic = response.data.data
            } catch (error) {
                this.error = handleError(error)
            } finally {
                this.loading = false
            }
        }
    }
})