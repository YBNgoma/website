import { getPayload } from 'payload'
import config from '@/payload.config'
import { NextRequest, NextResponse } from 'next/server'

export async function POST(req: NextRequest) {
    const payload = await getPayload({ config })
    const { user } = await payload.auth(req)

    if (!user || user.role !== 'student') {
        return NextResponse.json({ error: 'Unauthorized' }, { status: 401 })
    }

    try {
        const { code } = await req.json()

        if (!code) {
            return NextResponse.json({ error: 'Class code is required' }, { status: 400 })
        }

        // Find the class with this code
        const classes = await payload.find({
            collection: 'classes',
            where: {
                classCode: {
                    equals: code.toUpperCase(),
                },
            },
        })

        if (classes.docs.length === 0) {
            return NextResponse.json({ error: 'Invalid class code' }, { status: 404 })
        }

        const targetClass = classes.docs[0]

        // Check if student is already enrolled
        const studentIds = (targetClass.students || []).map((s: any) => (typeof s === 'object' ? s.id : s))
        if (studentIds.includes(user.id)) {
            return NextResponse.json({ message: 'Already enrolled' }, { status: 200 })
        }

        // Add student to the class
        await payload.update({
            collection: 'classes',
            id: targetClass.id,
            data: {
                students: [...studentIds, user.id],
            },
        })

        return NextResponse.json({ message: 'Successfully joined class', className: targetClass.name }, { status: 200 })
    } catch (error) {
        console.error('Join class error:', error)
        return NextResponse.json({ error: 'Internal server error' }, { status: 500 })
    }
}
