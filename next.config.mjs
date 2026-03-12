import { withPayload } from '@payloadcms/next/withPayload'
import { createJiti } from 'jiti'
import { fileURLToPath } from 'node:url'
import path from 'node:path'

const filename = fileURLToPath(import.meta.url)
const jiti = createJiti(filename)

// Load the TS config using Jiti
const config = await jiti.import('./payload.config.ts')

/** @type {import('next').NextConfig} */
const nextConfig = {
    /* config options here */
};

export default withPayload(nextConfig, config.default || config);
