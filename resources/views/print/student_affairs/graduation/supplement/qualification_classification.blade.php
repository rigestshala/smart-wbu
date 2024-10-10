@if(App::getLocale() == 'sq')
    @if($studentFinalGradeOverten == 10)
        <div>Student i shkëlqyer.</div>
    @elseif($studentFinalGradeOverten >= 8.5 && $studentFinalGradeOverten < 10)
        <div>Student me arritje shumë të mira.</div>
    @elseif($studentFinalGradeOverten >= 7 && $studentFinalGradeOverten < 8.5)
        <div>Student me arritje të mira.</div>
    @else
        <div>Student me arritje të kënaqshme.</div>
    @endif
@else
    @if($studentFinalGradeOverfour == 4)
        <div>High Honoured student.</div>
    @elseif($studentFinalGradeOverfour >= 3 && $studentFinalGradeOverfour < 4)
        <div>Honoured student.</div>
    @elseif($studentFinalGradeOverfour >= 2 && $studentFinalGradeOverfour < 3)
        <div>Student with very good achievements.</div>
    @else
        <div>Student with satisfactory achievements.</div>
    @endif
@endif