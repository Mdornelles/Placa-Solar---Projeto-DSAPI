import{
    getFinanceSummary
} from '../services/finance.service.js'

export async function getFinance(req, res) {
    try{
        const finance = await getFinanceSummary()

        return res.status(200).json(finance)
    } catch (error){
        console.error(error.message)
        return res.status(500).json({
            status: 'error',
            message: 'Error ao consultar dados financeiros'
        })
    }
}