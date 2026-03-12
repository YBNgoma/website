import type { CollectionConfig } from 'payload'

export const Announcements: CollectionConfig = {
    slug: 'announcements',
    labels: {
        singular: 'Announcement',
        plural: 'Announcements',
    },
    admin: {
        useAsTitle: 'title',
        defaultColumns: ['title', 'urgency_level', 'published_date', 'featured'],
    },
    access: {
        read: () => true,
    },
    fields: [
        {
            name: 'title',
            type: 'text',
            required: true,
            label: 'Announcement Title',
        },
        {
            name: 'content',
            type: 'richText',
            required: true,
            label: 'Content',
        },
        {
            name: 'urgency_level',
            type: 'select',
            required: true,
            defaultValue: 'normal',
            options: [
                {
                    label: 'Normal',
                    value: 'normal',
                },
                {
                    label: 'Red Alert (Urgent)',
                    value: 'red-alert',
                },
            ],
            admin: {
                description: 'Red Alert will display with Victory Red highlighting',
            },
        },
        {
            name: 'published_date',
            type: 'date',
            required: true,
            defaultValue: () => new Date().toISOString(),
            label: 'Published Date',
        },
        {
            name: 'featured',
            type: 'checkbox',
            defaultValue: false,
            label: 'Feature on Homepage',
        },
        {
            name: 'author',
            type: 'relationship',
            relationTo: 'users',
            required: true,
            admin: {
                position: 'sidebar',
                readOnly: true,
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
        {
            name: 'class',
            type: 'relationship',
            relationTo: 'classes',
            required: false,
            admin: {
                description: 'Leave empty for a global/school-wide announcement',
            },
        },
    ],
}
