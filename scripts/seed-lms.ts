import { getPayload } from 'payload'
import config from '../payload.config'
import path from 'path'

async function seed() {
  const payload = await getPayload({ config })

  console.log('Seeding LMS Data...')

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
        name: 'Class 1-A',
        classTeacher: teacher.id,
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

    // 5. Create Attendance for today
    const attendance = await payload.create({
      collection: 'attendance',
      data: {
        date: new Date().toISOString(),
        class: classA.id,
        student: student.id,
        status: 'present',
        notes: 'On time',
      }
    })
    console.log('Created Attendance Record')

    // 6. Create Timetable Entry
    const timetable = await payload.create({
      collection: 'timetable',
      data: {
        dayOfWeek: 'monday',
        startTime: '09:00',
        endTime: '10:00',
        class: classA.id,
        subject: math.id,
        teacher: teacher.id,
      }
    })
    console.log('Created Timetable Entry')

    // 7. Create Message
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

    console.log('Seeding Complete!')
    process.exit(0)
  } catch (err) {
    console.error('Error seeding data:', err)
    process.exit(1)
  }
}


seed()
