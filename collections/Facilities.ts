import { CollectionConfig } from 'payload'

export const Facilities: CollectionConfig = {
    slug: 'facilities',
    admin: {
        useAsTitle: 'title',
    },
    access: {
        read: () => true,
    },
    fields: [
        {
            name: 'title',
            type: 'text',
            required: true,
        },
        {
            name: 'description',
            type: 'textarea',
            required: true,
        },
        {
            name: 'icon',
            type: 'text',
            required: true,
            admin: {
                description: 'Emoji or simple text string representing the facility (e.g., 📚, 🏃, 🎭).',
            },
        },
        {
            name: 'colorTheme',
            type: 'select',
            defaultValue: 'victory-blue',
            options: [
                { label: 'Victory Blue', value: 'victory-blue' },
                { label: 'Victory Red', value: 'victory-red' },
            ],
        },
    ],
}
