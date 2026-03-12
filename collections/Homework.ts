import { CollectionConfig } from 'payload'

export const Homework: CollectionConfig = {
    slug: 'homework',
    admin: {
        useAsTitle: 'title',
        defaultColumns: ['title', 'class', 'subject', 'dueDate'],
    },
    fields: [
        {
            name: 'title',
            type: 'text',
            required: true,
        },
        {
            name: 'description',
            type: 'richText',
        },
        {
            name: 'submissionType',
            type: 'select',
            required: true,
            defaultValue: 'physical',
            options: [
                { label: 'Physical (Hand in class)', value: 'physical' },
                { label: 'Digital (Upload document)', value: 'digital' },
            ],
            admin: {
                description: 'How should students submit this homework?',
            },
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
            name: 'dueDate',
            type: 'date',
            required: true,
            admin: {
                date: {
                    pickerAppearance: 'dayAndTime',
                },
            },
        },
        {
            name: 'attachments',
            type: 'upload',
            relationTo: 'media',
            required: false,
            hasMany: true,
        },
        {
            name: 'createdBy',
            type: 'relationship',
            relationTo: 'users',
            required: true,
            admin: {
                readOnly: true,
                condition: (data) => !!data.createdBy, // Hide if not set? Or just read-only showing who created it.
            },
            hooks: {
                beforeChange: [
                    ({ req, operation, value }) => {
                        if (operation === 'create' && req.user) {
                            return req.user.id
                        }
                        return value
                    },
                ],
            },
        },
    ],
}
