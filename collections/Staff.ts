import { CollectionConfig } from 'payload'

export const Staff: CollectionConfig = {
    slug: 'staff',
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
        },
        {
            name: 'role',
            type: 'text',
            required: true,
        },
        {
            name: 'category',
            type: 'select',
            required: true,
            options: [
                { label: 'Leadership', value: 'leadership' },
                { label: 'Academic Staff', value: 'academic' },
                { label: 'Ancillary Staff', value: 'ancillary' },
            ],
        },
        {
            name: 'image',
            type: 'upload',
            relationTo: 'media',
            required: true,
        },
        {
            name: 'bio',
            type: 'textarea',
        },
    ],
}
