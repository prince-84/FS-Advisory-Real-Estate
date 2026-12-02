import Link from 'next/link';

export default function NotFound() {
  return (
    <div className="min-h-screen flex flex-col items-center justify-center bg-gray-50 text-gray-800 p-4">
      <h2 className="text-2xl font-semibold mb-2">404 - Page Not Found</h2>
      <p className="text-sm text-gray-500 mb-4">The requested page does not exist in the CMS.</p>
      <Link href="/" className="px-4 py-2 bg-neutral-900 text-white rounded text-sm hover:bg-neutral-800 transition">
        Return to CMS
      </Link>
    </div>
  );
}
