import { getPayload } from 'payload'
import config from '@/payload.config'
import { NextRequest, NextResponse } from 'next/server'

export async function GET(req: NextRequest) {
    const payload = await getPayload({ config })
    const { user } = await payload.auth(req)

    if (!user) {
        return NextResponse.json({ error: 'Unauthorized' }, { status: 401 })
    }

    try {
        let where: any = {}

        if (user.role === 'student') {
            where = {
                students: {
                    contains: user.id,
                },
            }
        } else if (user.role === 'teacher') {
            where = {
                teachers: {
                    contains: user.id,
                },
            }
        } else if (user.role !== 'admin') {
            return NextResponse.json({ docs: [] })
        }

        const classes = await payload.find({
            collection: 'classes',
            where,
            depth: 1,
        })

        return NextResponse.json(classes)
    } catch (error) {
        console.error('Fetch classes error:', error)
        return NextResponse.json({ error: 'Internal server error' }, { status: 500 })
    }
}
