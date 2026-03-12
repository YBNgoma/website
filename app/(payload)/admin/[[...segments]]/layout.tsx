/* THIS FILE WAS GENERATED AUTOMATICALLY BY PAYLOAD. */
import config from '@payload-config'
import '@payloadcms/next/css'
import { handleServerFunctions, RootLayout } from '@payloadcms/next/layouts'
import React from 'react'
import { importMap } from '@/app/(payload)/admin/importMap'

type Args = {
    children: React.ReactNode
}

const serverFunction: React.FC<Args> = async ({ children }) => {
    const func = await handleServerFunctions({ config, importMap })
    return func({ children })
}

const Layout = ({ children }: Args) => (
    <RootLayout config={config} importMap={importMap} serverFunction={serverFunction}>
        {children}
    </RootLayout>
)

export default Layout
