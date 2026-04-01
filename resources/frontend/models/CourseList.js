export default class CourseList {
    constructor() {
        this._courses = [];
    }

    init(courses) {
        this._courses = Array.isArray(courses) ? courses : [];
    }

    add(course) {
        this._courses.push(course);
    }

    remove(course) {
        this._courses = this._courses.filter((c) => c.id !== course.id);
    }

    [Symbol.iterator]() {
        let index = 0;
        const courses = this._courses;
        return {
            next() {
                if (index < courses.length) {
                    return { value: courses[index++], done: false };
                } else {
                    return { value: undefined, done: true };
                }
            }
        };
    }
}
