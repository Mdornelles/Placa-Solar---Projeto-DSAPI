import { Router } from "express";

import{
    getFinance
} from '../controllers/finance.controller.js'

import{
    verificarAutenticacao
} from '../middlewares/auth.middleware.js'

const router = Router()

router.use(verificarAutenticacao)

router.get ('/summary', getFinance)

export default router