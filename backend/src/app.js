import express from 'express'
import energyRoutes from './routes/energy.routes.js'

const app = express()

app.use(express.json())

app.get('/api/health', (req, res) => {
    res.status(200).json({
        status: 'online',
        message: 'Servidor funcionando'
    })
})

app.use('/api/energy', energyRoutes)

export default app