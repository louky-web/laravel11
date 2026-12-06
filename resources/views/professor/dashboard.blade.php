<thead class="text-xs text-gray-700 uppercase bg-gray-50">
    <tr>
        <th class="px-4 py-3">#</th>
        <th class="px-4 py-3">Étudiant</th>
        <th class="px-4 py-3">Matricule</th>
        <th class="px-4 py-3 text-center">Statut</th>
        <th class="px-4 py-3 text-center">Heure</th>
        <th class="px-4 py-3 text-center">Points</th>
    </tr>
</thead>
<tbody id="attendanceBody">
    @forelse($attendances ?? [] as $attendance)
    <tr class="bg-white border-b hover:bg-gray-50 transition" id="row-{{ $attendance->student_id }}">
        <td class="px-4 py-3 text-gray-500">{{ $loop->iteration }}</td>
        <td class="px-4 py-3">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center font-bold text-xs">
                    {{ $attendance->student->initials ?? 'XX' }}
                </div>
                <div>
                    <p class="font-semibold text-gray-900">{{ $attendance->student->full_name ?? 'N/A' }}</p>
                    <p class="text-xs text-gray-400">{{ $attendance->student->classe->name ?? '' }}</p>
                </div>
            </div>
        </td>
        <td class="px-4 py-3 text-sm text-gray-500">{{ $attendance->student->matricule ?? '-' }}</td>
        <td class="px-4 py-3">
            <!-- Boutons de présence -->
            <div class="flex justify-center gap-1">
                <button onclick="markAttendance({{ $activeSession->id }}, {{ $attendance->student_id }}, 'present')"
                    class="attendance-btn btn-present px-3 py-1.5 rounded-lg text-xs font-bold transition border-2
                    {{ $attendance->status === 'present' ? 'bg-green-500 text-white border-green-500' : 'bg-white text-green-600 border-green-300 hover:bg-green-50' }}">
                    ✅ Présent
                </button>
                <button onclick="markAttendance({{ $activeSession->id }}, {{ $attendance->student_id }}, 'late')"
                    class="attendance-btn btn-late px-3 py-1.5 rounded-lg text-xs font-bold transition border-2
                    {{ $attendance->status === 'late' ? 'bg-yellow-400 text-white border-yellow-400' : 'bg-white text-yellow-600 border-yellow-300 hover:bg-yellow-50' }}">
                    ⏰ Retard
                </button>
                <button onclick="markAttendance({{ $activeSession->id }}, {{ $attendance->student_id }}, 'absent')"
                    class="attendance-btn btn-absent px-3 py-1.5 rounded-lg text-xs font-bold transition border-2
                    {{ $attendance->status === 'absent' ? 'bg-red-500 text-white border-red-500' : 'bg-white text-red-600 border-red-300 hover:bg-red-50' }}">
                    ❌ Absent
                </button>
            </div>
        </td>
        <td class="px-4 py-3 text-center text-sm text-gray-500" id="time-{{ $attendance->student_id }}">
            {{ $attendance->arrival_time ? \Carbon\Carbon::parse($attendance->arrival_time)->format('H:i') : '-' }}
        </td>
        <td class="px-4 py-3 text-center font-bold {{ $attendance->points_earned >= 0 ? 'text-green-600' : 'text-red-600' }}"
            id="points-{{ $attendance->student_id }}">
            {{ $attendance->points_earned >= 0 ? '+' : '' }}{{ $attendance->points_earned }}
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="6" class="px-6 py-10 text-center text-gray-400">
            <i class="fas fa-users text-3xl mb-2 block"></i>
            Aucun étudiant dans cette classe
        </td>
    </tr>
    @endforelse
</tbody>