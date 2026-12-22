{{-- Shown when a sheet has no students: says why, so it is not mistaken for a fault. $exam --}}
<div class="empty">
    <p><strong>{{ bi('No students for this sheet.') }}</strong></p>
    @if ($exam->campus)
        <p>{{ str_replace(':campus', $exam->campus->name, bi('This exam is for :campus only, and no enrolled student of that campus matches.')) }}</p>
        <p>{{ bi('If the exam is for another campus, edit the exam in the Hifz Exams list and choose that campus, or "All Campuses".') }}</p>
    @else
        <p>{{ bi('No enrolled student matches the chosen class or category.') }}</p>
    @endif
</div>
