import type { CollectionConfig } from 'payload'

export const Gallery: CollectionConfig = {
    slug: 'gallery',
    labels: {
        singular: 'Gallery Album',
        plural: 'Gallery Albums',
    },
    admin: {
        useAsTitle: 'title',
        defaultColumns: ['title', 'category', 'date'],
    },
    access: {
        read: () => true, // Public access for viewing the gallery
    },
    fields: [
        {
            name: 'title',
            type: 'text',
            required: true,
            label: 'Album Title',
        },
        {
            name: 'category',
            type: 'select',
            required: true,
            options: [
                { label: 'Campus Life', value: 'campus-life' },
                { label: 'Sports', value: 'sports' },
                { label: 'Academics', value: 'academics' },
                { label: 'Events', value: 'events' },
                { label: 'Clubs', value: 'clubs' },
            ],
        },
        {
            name: 'date',
            type: 'date',
            required: true,
            label: 'Date of Event',
        },
        {
            name: 'description',
            type: 'textarea',
            label: 'Brief Description',
        },
        {
            name: 'coverImage',
            type: 'upload',
            relationTo: 'media',
            required: true,
            label: 'Cover Image',
        },
        {
            name: 'images',
            type: 'array',
            label: 'Gallery Images',
            minRows: 1,
            fields: [
                {
                    name: 'image',
                    type: 'upload',
                    relationTo: 'media',
                    required: true,
                },
                {
                    name: 'caption',
                    type: 'text',
                    label: 'Image Caption (Optional)',
                }
            ],
        },
    ],
}
