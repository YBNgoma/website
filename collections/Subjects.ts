import { CollectionConfig } from 'payload'

export const Subjects: CollectionConfig = {
    slug: 'subjects',
    admin: {
        useAsTitle: 'name',
    },
    access: {
        read: () => true,
    },
    fields: [
        {
            name: 'name',
            type: 'text',
            required: true,
            label: 'Subject Name',
        },
        {
            name: 'code',
            type: 'text',
            required: true,
            label: 'Subject Code (e.g., MAT101)',
        },
        {
            name: 'description',
            type: 'textarea',
        },
        {
            name: 'icon',
            type: 'text',
            admin: {
                description: 'Emoji or simple text string representing the subject (e.g., 📐, 🔬).',
            },
        },
    ],
}
