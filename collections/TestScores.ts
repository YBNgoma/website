import { CollectionConfig } from 'payload'

export const TestScores: CollectionConfig = {
    slug: 'test-scores',
    admin: {
        useAsTitle: 'id', // Ideally something more descriptive but we'll stick to ID for now or a hook to generate title
        defaultColumns: ['test', 'student', 'score', 'grade'],
    },
    fields: [
        {
            name: 'test',
            type: 'relationship',
            relationTo: 'tests',
            required: true,
        },
        {
            name: 'student',
            type: 'relationship',
            relationTo: 'users',
            filterOptions: {
                role: { equals: 'student' },
            },
            required: true,
        },
        {
            name: 'score',
            type: 'number',
            required: true,
        },
        {
            name: 'grade',
            type: 'text',
            // Could be auto-calculated hook based on score/maxScore
            required: false,
        },
    ],
}
