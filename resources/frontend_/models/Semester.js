import CourseList from "./CourseList";

export default class Semester {
    constructor() {
        this.courses = new CourseList();
        this.elective_placeholders_list = new CourseList();
        this.elective_list = new CourseList();
    }

    init(courses, elective_placeholders_list, elective_list) {
        this.courses.init(courses);
        this.elective_placeholders_list.init(elective_placeholders_list);
        this.elective_list.init(elective_list);
    }
}