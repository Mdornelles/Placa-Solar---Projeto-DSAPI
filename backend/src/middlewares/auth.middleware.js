export async function verificarAutenticacao(req, res, next) {
    res.set('Cache-Control', 'no-store')

    const cookie = req.headers.cookie || ''

    const sessao = cookie
        .split(';')
        .map(item => item.trim())
        .find(item => item.startsWith('ELEKEEPER_SESSION='))

    if (!sessao) {
        return res.status(401).json({
            message: 'Acesso não autorizado'
        })
    }

    try {
        const resposta = await fetch(
            'http://localhost:8000/sessao.php',
            {
                headers: { Cookie: sessao },
                signal: AbortSignal.timeout(5000),
                redirect: 'error'
            }
        )

        if (resposta.status === 401) {
            return res.status(401).json({
                message: 'Sessão inválida ou expirada'
            })
        }

        if (!resposta.ok) {
            throw new Error('Falha na autenticação')
        }

        const dados = await resposta.json()

        if (dados.autenticado !== true) {
            return res.status(401).json({
                message: 'Acesso não autorizado'
            })
        }

        next()

    } catch (erro) {
        return res.status(503).json({
            message: 'Servidor de autenticação indisponível'
        })
    }
}