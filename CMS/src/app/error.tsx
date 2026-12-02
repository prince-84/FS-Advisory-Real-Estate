'use client';

export default function ErrorPage({
  error,
  reset,
}: {
  error: Error & { digest?: string };
  reset: () => void;
}) {
  return (
    <div className="min-h-screen flex flex-col items-center justify-center p-4 bg-gray-50 text-gray-800 font-sans">
      <div className="max-w-md w-full bg-white p-6 rounded-lg shadow-sm border border-gray-200 text-center">
        <h2 className="text-xl font-semibold mb-2">Something went wrong</h2>
        <p className="text-sm text-gray-500 mb-4">Please try refreshing or returning to the dashboard.</p>
        <button
          onClick={() => reset()}
          className="px-4 py-2 bg-neutral-900 text-white rounded text-sm hover:bg-neutral-800 transition"
        >
          Try Again
        </button>
      </div>
    </div>
  );
}
