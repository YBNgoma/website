import { CollectionConfig } from 'payload'

export const Messages: CollectionConfig = {
    slug: 'messages',
    admin: {
        useAsTitle: 'subject',
    },
    fields: [
        {
            name: 'sender',
            type: 'relationship',
            relationTo: 'users',
            required: true,
            admin: {
                readOnly: true, // Should be set by hook ideally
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
            name: 'recipient',
            type: 'relationship',
            relationTo: 'users',
            required: true,
        },
        {
            name: 'subject',
            type: 'text',
            required: true,
        },
        {
            name: 'content',
            type: 'textarea',
            required: true,
        },
        {
            name: 'read',
            type: 'checkbox',
            defaultValue: false,
        },
        {
            name: 'timestamp',
            type: 'date',
            admin: {
                readOnly: true,
            },
            defaultValue: () => new Date().toISOString(),
        },
    ],
}
