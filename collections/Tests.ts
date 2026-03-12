import { CollectionConfig } from 'payload'

export const Tests: CollectionConfig = {
    slug: 'tests',
    admin: {
        useAsTitle: 'title',
    },
    fields: [
        {
            name: 'title',
            type: 'text',
            required: true,
            label: 'Test Title (e.g., Mid-Term Exam)',
        },
        {
            name: 'date',
            type: 'date',
            required: true,
        },
        {
            name: 'class',
            type: 'relationship',
            relationTo: 'classes',
            required: true,
        },
        {
            name: 'subject',
            type: 'relationship',
            relationTo: 'subjects',
            required: true,
        },
        {
            name: 'maxScore',
            type: 'number',
            required: true,
            defaultValue: 100,
        },
    ],
}
