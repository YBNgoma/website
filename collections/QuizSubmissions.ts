import { CollectionConfig } from 'payload'

export const QuizSubmissions: CollectionConfig = {
    slug: 'quiz-submissions',
    fields: [
        {
            name: 'quiz',
            type: 'relationship',
            relationTo: 'quizzes',
            required: true,
        },
        {
            name: 'student',
            type: 'relationship',
            relationTo: 'users',
            required: true,
        },
        {
            name: 'answers',
            type: 'json',
            required: true,
            label: 'Student Answers', // Could be structured better, but JSON gives flexibility for now
        },
        {
            name: 'score',
            type: 'number',
        },
    ],
}
