import { getPayload } from 'payload'
import config from '../../../payload.config'
import { NextResponse } from 'next/server'

export async function GET() {
    const payload = await getPayload({ config })

    console.log('Seeding LMS Data via API...')

    try {
        // 1. Create Users (Teacher & Student)
        // Check if they exist first to avoid duplicates if run multiple times
        const existingTeacher = await payload.find({
            collection: 'users',
            where: { email: { equals: 'teacher@school.com' } },
        })

        let teacher
        if (existingTeacher.totalDocs > 0) {
            teacher = existingTeacher.docs[0]
            console.log('Teacher already exists:', teacher.email)
        } else {
            teacher = await payload.create({
                collection: 'users',
                data: {
                    email: 'teacher@school.com',
                    password: 'password123',
                    name: 'Mr. Anderson',
                    role: 'teacher',
                },
            })
            console.log('Created Teacher:', teacher.email)
        }

        const existingStudent = await payload.find({
            collection: 'users',
            where: { email: { equals: 'student@school.com' } },
        })

        let student
        if (existingStudent.totalDocs > 0) {
            student = existingStudent.docs[0]
            console.log('Student already exists:', student.email)
        } else {
            student = await payload.create({
                collection: 'users',
                data: {
                    email: 'student@school.com',
                    password: 'password123',
                    name: 'Neo',
                    role: 'student',
                },
            })
            console.log('Created Student:', student.email)
        }

        // 2. Create Classes
        const classA = await payload.create({
            collection: 'classes',
            data: {
                name: 'Mathematics 101',
                classTeacher: teacher.id,
                teachers: [teacher.id],
                students: [student.id],
            },
        })
        console.log('Created Class:', classA.name)

        // 3. Create Subject
        const math = await payload.create({
            collection: 'subjects',
            data: {
                name: 'Mathematics',
                code: 'MAT101',
            },
        })
        console.log('Created Subject:', math.name)

        // 4. Create Homework
        const homework = await payload.create({
            collection: 'homework',
            data: {
                title: 'Algebra 101',
                submissionType: 'physical',
                description: {
                    root: {
                        type: 'root',
                        format: '',
                        indent: 0,
                        version: 1,
                        children: [
                            {
                                type: 'paragraph',
                                format: '',
                                indent: 0,
                                version: 1,
                                children: [
                                    {
                                        mode: 'normal',
                                        text: 'Please complete exercises 1-10 on page 42.',
                                        type: 'text',
                                        style: '',
                                        version: 1,
                                        detail: 0,
                                        format: 0,
                                    },
                                ],
                            },
                        ],
                    },
                },
                class: classA.id,
                subject: math.id,
                dueDate: new Date(Date.now() + 7 * 24 * 60 * 60 * 1000).toISOString(),
                createdBy: teacher.id,
            },
        })
        console.log('Created Homework:', homework.title)

        // 5. Create Message
        const message = await payload.create({
            collection: 'messages',
            data: {
                sender: teacher.id,
                recipient: student.id,
                subject: 'Welcome to Class',
                content: 'Welcome to the new semester, Neo.',
                read: false,
                timestamp: new Date().toISOString(),
            }
        })
        console.log('Created Message:', message.subject)

        return NextResponse.json({ success: true, message: 'Database seeded successfully!' })
    } catch (err: any) {
        console.error('Error seeding data:', err)
        return NextResponse.json({ success: false, error: err.message }, { status: 500 })
    }
}
