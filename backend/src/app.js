import express from 'express'
import cors from 'cors'
import energyRoutes from './routes/energy.routes.js'
import financeRoutes from './routes/finance.routes.js'


const app = express()

app.use(cors({
    origin: [
        'http://localhost:5500',
        'http://127.0.0.1:5500'
    ],
    credentials: true
}))

app.use('/api/finance', financeRoutes)

app.use(express.json())

app.get('/api/health', (req, res) => {
    res.status(200).json({
        status: 'online',
        message: 'Servidor funcionando'
    })
})

app.use('/api/energy', energyRoutes)

export default app