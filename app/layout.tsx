import type { Metadata } from "next";
import "./globals.css";
import Navbar from "@/components/layout/Navbar";
import Footer from "@/components/layout/Footer";
import ParentDock from "@/components/layout/ParentDock";
import { playfair, inter } from "@/lib/fonts";

export const metadata: Metadata = {
  title: "The Victory College | Excellence Through Innovation",
  description: "An elite, innovative school shaping tomorrow's leaders through academic excellence, innovation, and character development. Based in Harare, Zimbabwe.",
  keywords: ["Victory College", "Harare School", "Zimbabwe Education", "Elite School", "Academic Excellence"],
  authors: [{ name: "The Victory College" }],
  openGraph: {
    title: "The Victory College | Excellence Through Innovation",
    description: "An elite, innovative school shaping tomorrow's leaders",
    type: "website",
    locale: "en_US",
    url: "https://victorycollege.ac.zw",
    siteName: "The Victory College",
  },
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="en" suppressHydrationWarning>
      <head>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossOrigin="anonymous" />
      </head>
      <body className={`${inter.variable} ${playfair.variable}`} suppressHydrationWarning>
        <Navbar />
        <main className="min-h-screen pt-20">
          {children}
        </main>
        <Footer />
        <ParentDock />
      </body>
    </html>
  );
}
