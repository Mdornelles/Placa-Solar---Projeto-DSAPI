import { Router } from 'express'

import {
    getEnergy
} from '../controllers/energy.controller.js'

import {
    verificarAutenticacao
} from '../middlewares/auth.middleware.js'

const router = Router()

router.use(verificarAutenticacao)

router.get('/summary', getEnergy)

export default router