<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>All Submissions</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900">
  <div class="max-w-6xl mx-auto p-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-semibold">All Submissions</h1>
      <a href="/" class="text-sm text-blue-600 hover:underline">&larr; Back to form</a>
    </div>

    <div class="mt-6 overflow-x-auto bg-white shadow-sm ring-1 ring-gray-200 rounded-xl">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Email</th>
            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">First Name</th>
            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Last Name</th>
            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Address</th>
            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Gender</th>
            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Age</th>
            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Height (cm)</th>
            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Weight (kg)</th>
            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Created</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @forelse($items as $r)
            <tr class="hover:bg-gray-50">
              <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-800">{{ $r->email }}</td>
              <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-800">{{ $r->first_name }}</td>
              <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-800">{{ $r->last_name }}</td>
              <td class="px-4 py-3 text-sm text-gray-800">{{ $r->address }}</td>
              <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-800">{{ $r->gender ?? '—' }}</td>
              <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-800">{{ $r->age ?? '—' }}</td>
              <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-800">{{ $r->height ?? '—' }}</td>
              <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-800">{{ $r->weight ?? '—' }}</td>
              <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">
                @if($r->created_at)
                  <time datetime="{{ $r->created_at->toIso8601String() }}">{{ $r->created_at->format('Y-m-d H:i') }}</time>
                @else
                  —
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="9" class="px-4 py-10 text-center text-sm text-gray-500">No submissions yet.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
