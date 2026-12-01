import { Router } from 'express'

import {
    getEnergy
} from '../controllers/energy.controller.js'

const router = Router()

router.get('/summary', getEnergy)

export default router