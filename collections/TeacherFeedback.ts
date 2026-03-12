import { CollectionConfig } from 'payload'

export const TeacherFeedback: CollectionConfig = {
    slug: 'teacher-feedback',
    admin: {
        useAsTitle: 'id',
    },
    fields: [
        {
            name: 'student',
            type: 'relationship',
            relationTo: 'users',
            required: true,
            filterOptions: {
                role: { equals: 'student' },
            },
        },
        {
            name: 'teacher',
            type: 'relationship',
            relationTo: 'users',
            required: true,
            filterOptions: {
                role: { equals: 'teacher' },
            },
        },
        {
            name: 'type',
            type: 'select',
            required: true,
            options: [
                { label: 'Positive', value: 'positive' },
                { label: 'Neutral', value: 'neutral' },
                { label: 'Warning', value: 'warning' },
            ],
            defaultValue: 'neutral',
        },
        {
            name: 'comment',
            type: 'textarea',
            required: true,
        },
        {
            name: 'date',
            type: 'date',
            required: true,
        },
    ],
}
