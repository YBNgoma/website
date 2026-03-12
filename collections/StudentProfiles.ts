import { CollectionConfig } from 'payload'

export const StudentProfiles: CollectionConfig = {
    slug: 'student-profiles',
    admin: {
        useAsTitle: 'student',
    },
    fields: [
        {
            name: 'student',
            type: 'relationship',
            relationTo: 'users',
            required: true,
            unique: true,
            filterOptions: {
                role: { equals: 'student' },
            },
        },
        {
            name: 'attendance',
            type: 'number',
            defaultValue: 100,
            required: true,
        },
        {
            name: 'gpa',
            type: 'number',
            defaultValue: 0,
            required: true,
        },
        {
            name: 'feeBalance',
            type: 'number',
            defaultValue: 0,
            required: true,
        },
        {
            name: 'feeDueDate',
            type: 'date',
            required: false,
        },
    ],
}
