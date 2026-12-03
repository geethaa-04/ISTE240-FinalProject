// for ensuring completed lessons are greyed out and whatnot

document.addEventListener('DOMContentLoaded', () => {
    completedLessons.forEach(lessonID => {
        const lesson = document.getElementById(lessonID);
        if (lesson) {
            lesson.setAttribute('completed', 'true');
            if (lessonID.substring(2) == "99") {
                topic = document.getElementById(lessonID.substring(0, 2) + "00");
                topic.setAttribute('completed', true);
            }
        }
    });
});