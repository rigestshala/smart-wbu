import {useState, useContext, useEffect} from 'react';
import {CourseRegistrationContext} from './CourseRegistration'

export default function CourseVersion({data}) {
    const {selectedCoursesState, remainingEctsState} = useContext(CourseRegistrationContext)

    const [selectedCourses, updateSelectedCourses] = selectedCoursesState;
    const [remainingEcts, updateRemainingEcts] = remainingEctsState;

    const [selected, setSelected] = useState(null);

    const updateSelected = (course) => {
        if(!canSelect(course)) return
        if(selected?.id === course.id){
            setSelected(null)
            const newCourses = selectedCourses.filter(c => c.id !== course.id)
            updateSelectedCourses(newCourses)
            return;
        }
        const newCourses = selectedCourses.filter(course => course.id !== selected?.id)
        setSelected(course);
        updateSelectedCourses([...newCourses, data.find(c => c.id === course.id)])
    }
    
    const canSelect = (course) => selected?.version_id === course.version_id || course.ects <= remainingEcts
    
    const isSelected = (course) => selected?.id === course.id;
    
    const isElective = (course) => course.curricula.pivot.semester == 0

    useEffect(() => {
        const selectedIds = selectedCourses.map(c => c.id)
        const availableIds = data.map(d => d.id)
        const selected = availableIds.find(x => selectedIds.includes(x))
        setSelected(data.find(x => x.id === selected))
    }, [selectedCoursesState])

    return (
        <div className="flex-col items-start bg-opacity-70">
            {data.map(course => (
                <div className={`relative flex flex-col md:flex-row items-start md:items-center gap-2 md:gap-3 py-2 px-4 first:rounded-t-md last:rounded-b-md  select-none cursor-pointer
                    ${isSelected(course) ? 'bg-green-300 hover:bg-green-400 border border-green-500' : (canSelect(course) ? 'bg-white hover:bg-yellow-100 border ' : 'bg-gray-200 hover:bg-gray-200 border-gray-300 border !cursor-not-allowed')}`} 
                    onClick={() => updateSelected(course)}
                    key={course.id}>
                        {course.version_id}
                    <input type="checkbox" className='absolute -left-2 rounded-full md:rounded-none md:static !cursor-inherit !checked:cursor-inherit bg-white md:bg-transparent focus:outline-none focus:ring-offset-0 focus:ring-0' checked={selected?.id === course.id} onChange={() => {}}></input>
                    <div>{course.code} - {course.section_order}</div>
                    <div>
                        <span className="font-medium underline">{course.name}</span>
                        {course.comment && <em className="ml-2">({course.comment})</em>}
                    </div>
                    <div className='hidden md:block'>&#8942;</div>
                    <div>{course.ects} ECTS</div>
                    <div className='hidden md:block'>&#8942;</div>
                    <div>{course.lecturer.full_name_with_title}</div>
                    {isElective(course) && (
                        <div className='bg-amber-200 rounded-full text-xs py-1 px-2'>Elective</div>

                    )}
                </div>
            ))}
        </div>
    )
}