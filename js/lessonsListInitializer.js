// for ensuring completed lessons are greyed out and whatnot

document.addEventListener('DOMContentLoaded', () => {
    completedLessons.forEach(lessonID => {
        const lesson = document.getElementById(lessonID);
        if (lesson) {
            lesson.setAttribute('completed', 'true');
            lesson.style.color = "red";
        }
    });
});