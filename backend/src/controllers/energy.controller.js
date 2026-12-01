import {
    getEnergySummary
} from '../services/energy.service.js'

export async function getEnergy(req, res) {
    try {
        const energy = await getEnergySummary()

        return res.status(200).json(energy)

    } catch (error) {
        console.error(error.message)

        return res.status(500).json({
            status: 'error',
            message: 'Erro ao consultar dados energéticos'
        })
    }
}