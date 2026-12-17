```sql
-- ==========================================
-- WEEK 3 WORKSHOP
-- Student Learning Resource Platform
-- Database: np03cs4a250017
-- ==========================================

USE np03cs4a250017;

-- ==========================================
-- SECTION 1: DATABASE DESIGN
-- ==========================================

-- Main tables:
-- Courses
-- Resources
--
-- Courses has a one-to-many relationship
-- with Resources.
--
-- Primary Keys:
-- Courses.CourseID
-- Resources.ResourceID
--
-- Foreign Key:
-- Resources.CourseID references Courses.CourseID

-- ==========================================
-- SECTION 2: NORMALIZATION
-- ==========================================

-- 1NF: Each column contains atomic values.
-- 2NF: Non-key attributes depend on the whole primary key.
-- 3NF: Non-key attributes depend only on the primary key.
-- Course information is stored separately from resource information.

-- ==========================================
-- SECTION 3: FOREIGN KEY
-- ==========================================

-- Existing foreign key verified:
-- Resources_ibfk_1
-- Resources.CourseID references Courses.CourseID.
--
-- Do not execute another ALTER TABLE statement.
-- The foreign key already exists.

-- ==========================================
-- SECTION 4: CHECK EXISTING DATA
-- ==========================================

SELECT * FROM Courses;

SELECT * FROM Resources;

-- Check for resources without a valid course

SELECT
    r.ResourceID,
    r.ResourceTitle,
    r.CourseID
FROM Resources r
LEFT JOIN Courses c
    ON r.CourseID = c.CourseID
WHERE c.CourseID IS NULL;

-- ==========================================
-- SECTION 5: INNER JOIN
-- Display resources with their course names
-- ==========================================

SELECT
    r.ResourceID,
    r.ResourceTitle,
    r.ResourceType,
    c.CourseName
FROM Resources r
INNER JOIN Courses c
    ON r.CourseID = c.CourseID;

-- ==========================================
-- SECTION 6: LEFT JOIN
-- Display all courses and their resources
-- ==========================================

SELECT
    c.CourseID,
    c.CourseName,
    r.ResourceTitle
FROM Courses c
LEFT JOIN Resources r
    ON c.CourseID = r.CourseID;

-- ==========================================
-- SECTION 7: CREATE AND USE VIEW
-- ==========================================

CREATE OR REPLACE VIEW CourseResourceView AS
SELECT
    r.ResourceID,
    r.ResourceTitle,
    r.ResourceType,
    c.CourseName,
    c.DurationWeeks
FROM Resources r
INNER JOIN Courses c
    ON r.CourseID = c.CourseID;

SELECT * FROM CourseResourceView;

-- ==========================================
-- SECTION 8: AGGREGATION AND GROUP BY
-- Count resources available for each course
-- ==========================================

SELECT
    c.CourseName,
    COUNT(r.ResourceID) AS TotalResources
FROM Courses c
LEFT JOIN Resources r
    ON c.CourseID = r.CourseID
GROUP BY
    c.CourseID,
    c.CourseName
ORDER BY TotalResources DESC;

-- ==========================================
-- SECTION 9: COMMON TABLE EXPRESSION (CTE)
-- ==========================================

WITH ResourceCounts AS (
    SELECT
        CourseID,
        COUNT(*) AS TotalResources
    FROM Resources
    GROUP BY CourseID
)
SELECT
    c.CourseName,
    COALESCE(rc.TotalResources, 0) AS TotalResources
FROM Courses c
LEFT JOIN ResourceCounts rc
    ON c.CourseID = rc.CourseID
ORDER BY TotalResources DESC;
```