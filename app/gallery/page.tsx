import config from '@/payload.config'
import { getPayload } from 'payload'
import Image from 'next/image'
import PageHero from '@/components/common/PageHero'

export const dynamic = 'force-dynamic'

export default async function GalleryPage() {
    const payload = await getPayload({ config })

    // Fetch published gallery albums
    const galleryRes = await payload.find({
        collection: 'gallery',
        sort: '-date',
        limit: 100,
    })

    const albums = galleryRes.docs

    return (
        <main className="min-h-screen bg-off-white">
            <PageHero
                title="Photo Gallery"
                subtitle="Visual memories from The Victory College community."
                image="/images/campus-arial.png"
                pillText="Discover"
            />

            <section className="section container mx-auto px-4">
                {albums.length === 0 ? (
                    <div className="text-center text-slate-grey py-16">
                        <p className="text-xl">No gallery albums available yet.</p>
                    </div>
                ) : (
                    <div className="space-y-16">
                        {albums.map((album) => (
                            <div key={album.id} className="bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
                                <div className="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 gap-4">
                                    <div>
                                        <div className="inline-block px-3 py-1 bg-victory-blue/10 text-victory-blue font-bold text-xs uppercase tracking-wider rounded-full mb-3">
                                            {album.category?.replace('-', ' ')}
                                        </div>
                                        <h2 className="text-3xl font-serif font-bold text-victory-blue mb-2">{album.title}</h2>
                                        <p className="text-slate-grey max-w-2xl">{album.description}</p>
                                    </div>
                                    <div className="text-slate-grey text-sm font-semibold whitespace-nowrap">
                                        {new Date(album.date).toLocaleDateString('en-US', {
                                            month: 'long',
                                            day: 'numeric',
                                            year: 'numeric'
                                        })}
                                    </div>
                                </div>

                                {/* Masonry-style Grid for Images */}
                                <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                    {/* Cover Image */}
                                    {album.coverImage && typeof album.coverImage === 'object' && album.coverImage.url && (
                                        <div className="relative aspect-square rounded-xl overflow-hidden group cursor-pointer lg:col-span-2 lg:row-span-2">
                                            <Image
                                                src={album.coverImage.url}
                                                alt={album.coverImage.alt || album.title}
                                                fill
                                                className="object-cover group-hover:scale-105 transition-transform duration-500"
                                            />
                                        </div>
                                    )}

                                    {/* Gallery Images */}
                                    {album.images?.map((imgItem: any, idx: number) => {
                                        if (!imgItem.image || typeof imgItem.image !== 'object' || !imgItem.image.url) return null;
                                        return (
                                            <div key={idx} className="relative aspect-square rounded-xl overflow-hidden group cursor-pointer shadow-sm">
                                                <Image
                                                    src={imgItem.image.url}
                                                    alt={imgItem.caption || imgItem.image.alt || `Gallery image ${idx + 1}`}
                                                    fill
                                                    className="object-cover group-hover:scale-105 transition-transform duration-500"
                                                />
                                                {imgItem.caption && (
                                                    <div className="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                                                        <p className="text-white text-sm font-medium">{imgItem.caption}</p>
                                                    </div>
                                                )}
                                            </div>
                                        )
                                    })}
                                </div>
                            </div>
                        ))}
                    </div>
                )}
            </section>
        </main>
    )
}
