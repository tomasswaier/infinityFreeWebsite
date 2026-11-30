# Exam Prep Website

A website I created to help my peers prepare for exams more easily. It does **not** store any user data it doesn't need(only started user data is authentication for admins and submit counters).

Hosted at: https://maryann.free.nf/school/2

## Screenshots

### Home page
![Home page](readmeImages/homePage.png)

### Subjects page
![Subjects page](readmeImages/subjectsPage.png)

### Admin page
![Admin page](readmeImages/adminPage.png)

## Statistics

As of 30.11.2026:

- About 36,500 test submissions, which is roughly 100 tests per second-year student.
- Study guides have about 1,700 views.

## Possible extensions

### Tests

- Add an option type where the user has to sort a list of answers by dragging.
- Change the question creator so that multiple option types can be under one question (the DB supports it, the frontend doesn't).
- Change the question creator so that multiple images can exist under one question.
- Fix the `booleanquestiononecorrect` display. At the moment it is always in the same order, it should be randomized.

### AI Usage in project

- **AI:** Most of this project was written by hand as I was learning Laravel. AI was used heavily only during the last restyle of a few pages. If anyone would like to contribute feel free, but please test your features first.

### Other

- **MCP:** currently uses a workaround that connects the Go MCP server to an instance of this website in your browser. The problem is that it doesn't support images.
