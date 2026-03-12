import { NextResponse } from 'next/server'
import { getPayload } from 'payload'
import config from '@/payload.config'

export async function POST(req: Request) {
    try {
        const { email, password, name } = await req.json()

        if (!email || !password || !name) {
            return NextResponse.json(
                { error: 'Email, password, and name are required' },
                { status: 400 }
            )
        }

        const payload = await getPayload({ config })

        // Check if user already exists
        const existingUsers = await payload.find({
            collection: 'users',
            where: {
                email: { equals: email },
            },
        })

        if (existingUsers.totalDocs > 0) {
            return NextResponse.json(
                { error: 'Email already in use' },
                { status: 409 }
            )
        }

        // Create the new teacher with status 'pending'
        const newUser = await payload.create({
            collection: 'users',
            data: {
                email,
                password,
                name,
                role: 'teacher',
                status: 'pending',
            },
        })

        return NextResponse.json({
            message: 'Signup successful. Awaiting admin approval.',
            user: { id: newUser.id, email: newUser.email, status: newUser.status },
        }, { status: 201 })
        
    } catch (error) {
        console.error('Teacher signup error:', error)
        return NextResponse.json(
            { error: 'An error occurred during signup' },
            { status: 500 }
        )
    }
}
