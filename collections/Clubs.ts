import type { CollectionConfig } from 'payload'

export const Clubs: CollectionConfig = {
    slug: 'clubs',
    labels: {
        singular: 'Club',
        plural: 'Clubs',
    },
    admin: {
        useAsTitle: 'name',
        defaultColumns: ['name', 'status', 'teacher_in_charge'],
    },
    access: {
        read: () => true,
    },
    fields: [
        {
            name: 'name',
            type: 'text',
            required: true,
            label: 'Club Name',
        },
        {
            name: 'slug',
            type: 'text',
            required: true,
            unique: true,
            label: 'URL Slug',
            admin: {
                description: 'URL-friendly name (e.g., "robotics", "chess")',
            },
        },
        {
            name: 'badge_icon',
            type: 'upload',
            relationTo: 'media',
            required: true,
            label: 'Club Badge/Icon',
        },
        {
            name: 'description',
            type: 'richText',
            required: true,
            label: 'Description',
        },
        {
            name: 'gallery',
            type: 'relationship',
            relationTo: 'media',
            hasMany: true,
            label: 'Photo Gallery',
        },
        {
            name: 'teacher_in_charge',
            type: 'text',
            required: true,
            label: 'Teacher in Charge',
        },
        {
            name: 'status',
            type: 'select',
            required: true,
            defaultValue: 'active',
            options: [
                {
                    label: 'Active',
                    value: 'active',
                },
                {
                    label: 'Inactive',
                    value: 'inactive',
                },
            ],
        },
        {
            name: 'texture_theme',
            type: 'select',
            label: 'Background Texture',
            options: [
                {
                    label: 'None',
                    value: 'none',
                },
                {
                    label: 'Circuit Board (Robotics)',
                    value: 'circuit',
                },
                {
                    label: 'Marble (Chess)',
                    value: 'marble',
                },
                {
                    label: 'Waves (Swimming)',
                    value: 'waves',
                },
                {
                    label: 'Theatrical Curtain (Drama)',
                    value: 'curtain',
                },
            ],
        },
        {
            name: 'latest_update',
            type: 'group',
            label: 'Latest Update (Live Pulse)',
            fields: [
                {
                    name: 'title',
                    type: 'text',
                    label: 'Update Title',
                },
                {
                    name: 'photo',
                    type: 'upload',
                    relationTo: 'media',
                    label: 'Update Photo',
                },
                {
                    name: 'date',
                    type: 'date',
                    label: 'Update Date',
                },
            ],
        },
    ],
}
