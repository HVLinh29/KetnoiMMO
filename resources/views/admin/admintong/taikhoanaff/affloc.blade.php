  @foreach ($users as $index => $user)
      <tr class="hover:bg-gray-50 transition-colors duration-200">
          <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
              {{ $index + 1 }}
          </td>
          <td class="px-6 py-4 whitespace-nowrap">
              <div class="flex items-center">
                  <div class="h-10 w-10 flex-shrink-0">
                      <div
                          class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-medium">
                          {{ strtoupper(substr($user->fullname, 0, 2)) }}
                      </div>
                  </div>
                  <div class="ml-4">
                      <div class="text-sm font-medium text-gray-900">{{ $user->fullname }}</div>
                  </div>
              </div>
          </td>
          <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->email }}</td>
          <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->phone }}</td>
          <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">••••••••</td>
          <td class="px-6 py-4 whitespace-nowrap">
              <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                  Affiliate
              </span>
          </td>
          <td class="px-6 py-4 whitespace-nowrap">
              <form action="{{ route('admin.taikhoanaff.updateStatus', $user->id) }}" method="POST">
                  @csrf
                  <select name="status" onchange="this.form.submit()"
                      class="px-2 py-1 text-xs rounded border border-gray-300">

                      @if ($user->status == 'chờ duyệt')
                          <option value="chờ duyệt" selected>Chờ duyệt</option>
                          <option value="đã duyệt">Đã duyệt</option>
                      @elseif ($user->status == 'đã duyệt')
                          <option value="đã duyệt" selected>Đã duyệt</option>
                          <option value="khóa">Khóa</option>
                      @elseif ($user->status == 'khóa')
                          <option value="khóa" selected>Khóa</option>
                          <option value="đã duyệt">Đã duyệt</option>
                      @endif

                  </select>

              </form>
          </td>
          <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
              <form id="deleteForm{{ $user->id }}" action="{{ route('admin.taikhoanaff.destroy', $user->id) }}"
                  method="POST">
                  @csrf
                  @method('DELETE')
                  <button type="button" onclick="confirmDelete({{ $user->id }})"
                      class="text-red-600 hover:text-red-900 transition-colors duration-200 p-2 rounded-lg hover:bg-red-50">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0
                                     01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1
                                     0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                          </path>
                      </svg>
                  </button>
              </form>
          </td>
          <td>
              <a href="{{ route('admin.impersonate', $user->id) }}"
                  class="text-blue-600 hover:text-blue-900 transition-colors">
                  Xem chi tiết →
              </a>
          </td>

      </tr>
  @endforeach
